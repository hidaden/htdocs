const net = require("net");

const server = net.createServer((socket) => {
    socket.on("data", data => {
        console.log("Raw HTTP request:\n" + data.toString());

        const body = "Xin chào đồ án cơ sở 4!";

        socket.write("HTTP/1.1 200 OK\r\n");
        socket.write("Content-Type: text/plain\r\n");
        socket.write(`Content-Length: ${body.length}\r\n\r\n`);
        socket.write(body);
        socket.end();
    });
});

server.listen(8080, () => {
    console.log("Server đang chạy tại http://localhost:8080");
});
