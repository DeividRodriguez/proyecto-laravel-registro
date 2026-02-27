const express = require('express');
const app = express();
const mysql = require('mysql2');

const port = 3000;

app.use(express.urlencoded({ extended: true }));

// ============================
// CONEXIÓN A MYSQL (XAMPP)
// ============================
const db = mysql.createConnection({
    host: 'localhost',
    user: 'root',
    password: '', // XAMPP por defecto sin contraseña
    database: 'registro_node'
});

db.connect(err => {
    if (err) {
        console.log("Error conectando:", err);
    } else {
        console.log("Conectado a MySQL");
    }
});

// ============================
// VISTA PRINCIPAL (FORMULARIO)
// ============================
app.get('/', (req, res) => {
    res.send(`
    <!DOCTYPE html>
    <html>
    <head>
        <title>Registro</title>
        <style>
            body {
                margin: 0;
                font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                background: linear-gradient(135deg, #0f4c81, #1e90ff);
                display: flex;
                justify-content: center;
                align-items: center;
                height: 100vh;
            }

            .card {
                background: white;
                padding: 40px;
                border-radius: 15px;
                box-shadow: 0 10px 30px rgba(0,0,0,0.2);
                width: 350px;
                text-align: center;
            }

            h2 {
                color: #0f4c81;
                margin-bottom: 25px;
            }

            input {
                width: 100%;
                padding: 10px;
                margin: 10px 0;
                border: 1px solid #ccc;
                border-radius: 8px;
                font-size: 14px;
            }

            input:focus {
                border-color: #1e90ff;
                outline: none;
            }

            button {
                width: 100%;
                padding: 12px;
                background: #1e90ff;
                color: white;
                border: none;
                border-radius: 8px;
                font-size: 15px;
                cursor: pointer;
                transition: 0.3s;
            }

            button:hover {
                background: #0f4c81;
            }
        </style>
    </head>
    <body>
        <div class="card">
            <h2>Registro de Usuario</h2>
            <form method="POST" action="/registro">
                <input type="text" name="nombre" placeholder="Ingrese su nombre" required>
                <input type="text" name="cedula" placeholder="Ingrese su cédula" required>
                <button type="submit">Registrar</button>
            </form>
        </div>
    </body>
    </html>
    `);
});

// ============================
// REGISTRAR USUARIO EN MYSQL
// ============================
app.post('/registro', (req, res) => {

    const { nombre, cedula } = req.body;

    const sql = "INSERT INTO usuarios (nombre, cedula) VALUES (?, ?)";

    db.query(sql, [nombre, cedula], (err, result) => {

        if (err) {
            console.log(err);
            res.send("Error al registrar");
            return;
        }

        res.send(`
        <body style="font-family:Segoe UI; background:#f4f6f9; text-align:center; padding-top:100px;">
            <h2 style="color:#1e90ff;">Registro Exitoso</h2>
            <p><strong>Nombre:</strong> ${nombre}</p>
            <p><strong>Cédula:</strong> ${cedula}</p>
            <a href="/">
                <button style="padding:10px 20px; background:#1e90ff; color:white; border:none; border-radius:6px;">
                    Volver
                </button>
            </a>
        </body>
        `);
    });
});

// ============================
// INICIAR SERVIDOR (SIEMPRE AL FINAL)
// ============================
app.listen(port, () => {
    console.log(`Servidor funcionando en http://localhost:${port}`);
});