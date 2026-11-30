# Pruebas de autenticación y roles (Guía 05)

Fecha: 30/11/2026  
Responsable: Yeny Ñaca

| Caso | Acción | Resultado esperado | RF/RN | Resultado | Observación |
| :--- | :--- | :--- | :--- | :--- | :--- |
| CP01 | Ingresar como admin con los datos correctos | Inicio con «Administrador» y botón Salir | RF01 | OK | |
| CP02 | Contraseña equivocada | «Correo o contraseña incorrectos.» y conserva el correo | RF01 | OK | |
| CP03 | Correo que no existe | El mismo mensaje del CP02 | RF01 | OK | |
| CP04 | Enviar el formulario vacío | Dos mensajes de campo obligatorio | RF01 | OK | |
| CP05 | Seis intentos fallidos seguidos | 429 Too Many Requests | RF01 | OK | |
| CP06 | Sin sesión, abrir `/pacientes` | Redirige a `/login` y, al ingresar, vuelve a `/pacientes` | RF03 | OK | |
| CP07 | Con sesión, abrir `/login` | Redirige al inicio | RF01 | OK | |
| CP08 | Pulsar Salir y luego abrir `/pacientes` | Pide ingresar otra vez | RF01 | OK | |
| CP09 | Recepción: registrar un paciente | Se registra con aviso verde | RF04, RF03 | OK | |
| CP10 | Recepción: abrir `/personal-medico` y `/usuarios` | 403 en ambas | RF03 | OK | |
| CP11 | Recepción: ficha de paciente | Sin botón Eliminar | RF07, RF03 | OK | |
| CP12 | Médico: abrir `/pacientes` y una ficha | Lectura sin Registrar, Editar ni Eliminar | RF05, RF03 | OK | |
| CP13 | Médico: escribir `/pacientes/create` | 403 | RF03 | OK | |
| CP14 | Admin: eliminar un paciente sin citas | Se elimina con aviso | RF07 | OK | |
| CP15 | Admin: crear usuario con clave de 3 caracteres | «La contraseña debe tener al menos 8 caracteres.» | RF02 | OK | |
| CP16 | Admin: crear usuario y entrar con él | Ingresa y ve solo lo de su rol | RF02 | OK | |
| CP17 | Admin: editar un usuario sin escribir clave | Sigue entrando con la clave anterior | RF02 | OK | |
| CP18 | Admin: cambiar su propio rol o eliminarse | Error «No puedes cambiar tu propio rol.» / sin botón Eliminar | RF02 | OK | |
| CP19 | `route:list -v --path=pacientes` | `RolMiddleware` con los roles de la matriz | RF03 | OK | |