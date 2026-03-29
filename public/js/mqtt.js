export default class Mqtt {
    constructor() {
        const config = window.BITSTREAM_CONFIG?.mqtt ?? {};
        const protocol = config.protocol || (window.location.protocol === 'https:' ? 'wss' : 'ws');
        const host = config.host || window.location.hostname || 'localhost';
        const port = config.port || '9001';
        const path = config.path || '';

        this.url = `${protocol}://${host}:${port}${path}`;
        this.options = {
            clientId: 'mqttjs_' + Math.random().toString(16).substring(2, 8),
            username: config.username || '',
            password: config.password || ''
        };
        this.cliente = null;
        this.conectar();
        this.eventListeners = {};
    }

    conectar() {
        this.cliente = mqtt.connect(this.url, this.options);
        this.cliente.on("connect", () => {
            this.alterarStatus("Conectado");
            this.inscreverTopico("stream/Controlar");
            this.inscreverTopico("stream/UpdateVideo");
            this.inscreverTopico("stream/CreateVideo");
            this.inscreverTopico("stream/DeleteVideo");
        });
        this.cliente.on("message", (topic, message) => {
            if (this.eventListeners["message"]) {
                this.eventListeners["message"].forEach(callback => callback(topic, message));
            }
        });
        this.cliente.on("error", (error) => {
            console.error("Erro na conexao MQTT:", error);
            this.alterarStatus("Erro");
        });
    }

    desconectar() {
        if (this.cliente) {
            this.cliente.end();
            this.alterarStatus("Desconectado");
        }
    }

    inscreverTopico(topic) {
        this.cliente.subscribe(topic, (error) => {
            if (error) {
                console.error("Erro ao se inscrever no tópico:", error);
            } else {
                console.log("Inscrito com sucesso no tópico:", topic);
            }
        });
    }

    publishMessage(topic, message) {
        this.cliente.publish(topic, message, {}, (error) => {
            if (error) {
                console.error("Erro ao enviar mensagem:", error);
            } else {
                console.log("Mensagem enviada com sucesso:", message);
            }
        });
    }

    alterarStatus(status) {
        console.log("Status MQTT:", status);
    }

    on(event, callback) {
        if (!this.eventListeners[event]) {
            this.eventListeners[event] = [];
        }
        this.eventListeners[event].push(callback);
    }
}
