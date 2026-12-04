GUIA 11 - CREATE Y POST

1. Copia esta carpeta en C:\xampp\htdocs\guias_php\
2. Inicia Apache y MySQL.
3. Ejecuta database/database.sql en MySQL Workbench.
4. Revisa credenciales en models/Conexion.php.
5. Abre http://localhost/guias_php/guia_11_create_post/

Registra usuario, correo y contraseña de mínimo 8 caracteres. En Workbench verifica: USE cursophp_adso; SELECT id,usuario,email,password,fecha_registro FROM usuarios; La contraseña debe verse como hash. Intenta repetir correo/usuario y comprueba el mensaje de error. Actualizar después del registro no debe reenviar el POST (PRG).

Incluye validación de servidor, password_hash, PDO prepare/bindParam, excepciones y redirección 303.
