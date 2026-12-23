# Reparto de útiles entre pedidos mayoristas

Actividad 06 · Caso 02 · Franklin Flores Contreras

## Abrir en Laragon

1. Inicia MySQL. Para una instalación nueva, abre PowerShell en la carpeta del proyecto y ejecuta `composer install`.
2. En esa misma carpeta, abre MySQL como administrador con `mysql -h 127.0.0.1 -u root -p`. Si Laragon no reconoce `mysql` desde PowerShell, usa su terminal o la ruta completa de `mysql.exe`.
3. Cuando veas `mysql>`, escribe `SOURCE sql/instalar.sql`. Este script es para una instalación nueva y crea la base `frank_reparto_caso02`. Escribe `exit` después de cargarla.
4. En PowerShell ejecuta `php -S 127.0.0.1:8232 -t public`. Deja abierta esa terminal y entra al [sistema de reparto](http://127.0.0.1:8232/).

Se usó PHP 8.3 y MySQL 8.4. PHP requiere PDO MySQL, MySQLi y mbstring. Las pruebas web también usan cURL y DOM. Si el puerto o los datos de conexión son distintos, copia `config/ejemplo.php` a `config/local.php` y ajusta los valores para tu equipo.

## Cuentas de demostración

Todas usan la contraseña de prueba `123456789`.

La guía llama «ola» al grupo de pedidos que se prepara en un recorrido. En la web ese registro se muestra como «reparto».

| Perfil | Centro | Sur |
| --- | --- | --- |
| Recolector | `recolector_centro` | `recolector_sur` |
| Empacador | `empacador_centro` | `empacador_sur` |
| Auditoría | `auditoria_centro` | `auditoria_sur` |

`empacador_centro2` es una segunda cuenta del mismo rol para la prueba simultánea.

## Dónde está cada parte

| Parte | Archivo o carpeta |
| --- | --- |
| Abrir la aplicación | `public/index.php` |
| Recibir formularios, validar entradas y abrir vistas | `src/Controlador.php` |
| Consultar expediente e historial | `src/ConsultaOla.php` |
| Enviar, devolver y reenviar | `src/PreparacionOla.php` |
| Validar rol, sede y autor | `src/Permisos.php` |
| Calcular el orden y las cantidades | `src/ReglasReparto.php` |
| Confirmar y guardar el reparto | `src/ConfirmacionOla.php` |
| Consultas PDO y transacciones | `src/RepositorioPDO.php` |
| Resumen y exportación | `src/Reporte.php`, `src/ReporteHTML.php` y `src/ReporteCSV.php` |
| Páginas y estilos | `vistas/` y `public/estilos.css` |
| Instalación, datos y procedimiento | `sql/` |
| Pruebas, diagramas y resultados | `pruebas/`, `diagramas/` y `evidencias/` |

El resumen agrupa cada pedido una sola vez. Suma las entregas de las olas dentro del rango elegido y toma el faltante del último reparto incluido. Se puede consultar lo mismo por MySQLi con `php sql/consulta-mysqli.php 1 2026-12-22 2026-12-22`. El primer valor es la sede, 1 para Centro y 2 para Sur.

## Diagramas

- [Casos de uso](diagramas/01-casos-de-uso.svg)
- [Secuencia de confirmación](diagramas/02-confirmar.svg)
- [Clases y registros](diagramas/03-clases.svg)

Cada diagrama tiene su archivo Mermaid editable en `diagramas/`.

## Cómo repetir las pruebas

En MySQL ejecuta `SOURCE sql/instalar-pruebas.sql` una sola vez. Crea una base aparte que el conjunto de pruebas reinicia en cada caso. En dos terminales nuevas y dentro del proyecto, pon estas variables de PowerShell antes de arrancar PHP. Aquí se usa `root` sin contraseña como en el entorno local de prueba. Si tiene clave, escribe la de tu instalación en ambas terminales.

```powershell
$env:REPARTO_BASE = 'frank_reparto_caso02_pruebas'
$env:REPARTO_USUARIO = 'root'
$env:REPARTO_CLAVE = ''
```

En la primera terminal inicia `php -S 127.0.0.1:8233 -t public` y en la segunda `php -S 127.0.0.1:8234 -t public`. En una tercera terminal ejecuta `php pruebas/ejecutar.php`. Para repetir solo una prueba usa, por ejemplo, `php pruebas/ejecutar.php P01`. Si MySQL tiene contraseña, define `REPARTO_PRUEBAS_CLAVE` en esta última terminal. La opción `--guardar` actualiza la salida de los casos que pasan.

Abre el [índice de evidencias](evidencias.md) para ver cada resultado, los pasos de navegador y la versión de código probada.
