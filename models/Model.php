<?php
require_once $_SERVER["DOCUMENT_ROOT"] . "/app_prisma/configs/Connection.php";
require_once $_SERVER["DOCUMENT_ROOT"] . "/app_prisma/configs/PDOExceptionHandler.php";
class Model
{
    private $pdo;
    private $pdoExceptionHandler;
    private const CHANNEL_ALIASES = [
        'canal1' => ['canal1', 'extrema'],
        'canal2' => ['canal2', 'manaus'],
        'canal3' => ['canal3', 'saopaulo'],
        'extrema' => ['canal1', 'extrema'],
        'manaus' => ['canal2', 'manaus'],
        'saopaulo' => ['canal3', 'saopaulo'],
    ];

    public function __construct()
    {
        $this->pdo = (new Connection())->getConnection();
        $this->pdoExceptionHandler = new PDOExceptionHandler;
    }

    public function login(string $username, string $password): bool
    {
        try {
            $query = "SELECT * FROM users WHERE username = :username AND password = MD5(:password)";
            $stmt = $this->pdo->prepare($query);
            $stmt->bindParam(":username", $username, PDO::PARAM_STR);
            $stmt->bindParam(":password", $password, PDO::PARAM_STR);
            $stmt->execute();
            return $stmt->rowCount() > 0;
        } catch (PDOException $e) {
            $this->pdoExceptionHandler->PDOExceptionHandler($e);
            return false;
        }
    }


    public function deleteVideo($videoId)
    {
        try {
            $query = "DELETE FROM videos WHERE id = :id";
            $stmt = $this->pdo->prepare($query);
            $stmt->bindParam(':id', $videoId, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->rowCount() > 0;
        } catch (PDOException $e) {
            $this->pdoExceptionHandler->PDOExceptionHandler($e);
        }
    }

    public function getVideoById($videoId)
    {
        try {
            $query = "SELECT link, linkImage FROM videos WHERE id = :id";
            $stmt = $this->pdo->prepare($query);
            $stmt->bindParam(':id', $videoId, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            $this->pdoExceptionHandler->PDOExceptionHandler($e);
        }
    }

    public function getByPriority(string $location): array
    {
        try {
            $aliases = $this->getChannelAliases($location);
            $query = "SELECT * FROM videos WHERE filial IN (?, ?) ORDER BY priority ASC";
            $stmt = $this->pdo->prepare($query);
            $stmt->execute($aliases);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            $this->pdoExceptionHandler->PDOExceptionHandler($e);
            return [];
        }
    }

    public function getPriority(string $location): array
    {
        $aliases = $this->getChannelAliases($location);
        $query = "SELECT priority FROM videos WHERE filial IN (?, ?)";
        $stmt = $this->pdo->prepare($query);
        $stmt->execute($aliases);

        $result = $stmt->fetchAll(PDO::FETCH_COLUMN);
        return $result ?: [];
    }

    public function updateVideoOrder(array $orderedVideos, string $location): void
    {
        try {
            $canonicalLocation = $this->getCanonicalChannel($location);
            $aliases = $this->getChannelAliases($location);
            $filial = $this->getCanonicalChannel($filial);
            $this->pdo->beginTransaction();
            $normalizeQuery = "UPDATE videos SET filial = ? WHERE filial IN (?, ?)";
            $normalizeStmt = $this->pdo->prepare($normalizeQuery);
            $normalizeStmt->execute([$canonicalLocation, $aliases[0], $aliases[1]]);
            foreach ($orderedVideos as $priority => $videoId) {
                $priority += 1;
                $query = "UPDATE videos SET priority = :priority WHERE id = :id AND filial = :filial";
                $stmt = $this->pdo->prepare($query);
                $stmt->bindParam(':priority', $priority, PDO::PARAM_INT);
                $stmt->bindParam(':id', $videoId, PDO::PARAM_INT);
                $stmt->bindParam(':filial', $canonicalLocation, PDO::PARAM_STR);
                $stmt->execute();
            }
            $this->pdo->commit();
        } catch (PDOException $e) {
            $this->pdo->rollBack();
            $this->pdoExceptionHandler->PDOExceptionHandler($e);
        }
    }

    public function addVideo(string $link, string $title, int $priority, string $filial, ?string $linkImage): void
    {
        try {
            if (empty($link)) {
                throw new Exception('O link do vídeo não pode estar vazio.');
            }
            $this->pdo->beginTransaction();
            $query = "INSERT INTO videos (link, title, priority, filial, linkImage) VALUES (:link, :title, :priority, :filial, :linkImage);";
            $stmt = $this->pdo->prepare($query);
            $stmt->bindParam(":link", $link, PDO::PARAM_STR);
            $stmt->bindParam(":title", $title, PDO::PARAM_STR);
            $stmt->bindParam(':priority', $priority, PDO::PARAM_INT);
            $stmt->bindParam(':filial', $filial, PDO::PARAM_STR);
            $stmt->bindParam(':linkImage', $linkImage, PDO::PARAM_STR | PDO::PARAM_NULL);
            $stmt->execute();
            $this->pdo->commit();
        } catch (PDOException $e) {
            $this->pdo->rollBack();
            $this->pdoExceptionHandler->PDOExceptionHandler($e);
        } catch (Exception $e) {
            echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
        }
    }

    private function getCanonicalChannel(string $location): string
    {
        $key = strtolower(trim($location));
        return match ($key) {
            'extrema', 'canal1' => 'canal1',
            'manaus', 'canal2' => 'canal2',
            'saopaulo', 'canal3' => 'canal3',
            default => $key,
        };
    }

    private function getChannelAliases(string $location): array
    {
        $canonical = $this->getCanonicalChannel($location);
        return self::CHANNEL_ALIASES[$canonical] ?? [$canonical, $canonical];
    }
}
