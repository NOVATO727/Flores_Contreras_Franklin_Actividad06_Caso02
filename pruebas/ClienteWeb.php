<?php
declare(strict_types=1);

final class ClienteWeb
{
    private string $sesion = '';
    private string $token;

    public function __construct(private int $puerto, string $cuenta)
    {
        $inicio = $this->pedir();
        $this->token = $this->leerToken($inicio['cuerpo']);
        $respuesta = $this->post(['accion' => 'entrar', 'usuario' => $cuenta, 'clave' => 'Reparto02-demo!']);
        comprobar($respuesta['codigo'] === 303, "Ingreso $cuenta en $puerto", $respuesta['codigo']);
        $this->token = $this->leerToken($this->pedir()['cuerpo']);
    }

    private function leerToken(string $html): string
    {
        if (!preg_match('/name="token" value="([a-f0-9]+)"/', $html, $datos)) {
            throw new RuntimeException('No se encontró el token del formulario.');
        }
        return $datos[1];
    }

    public function solicitud(string $ruta = '/', ?array $datos = null): CurlHandle
    {
        $curl = curl_init("http://127.0.0.1:$this->puerto$ruta");
        curl_setopt_array($curl, [CURLOPT_RETURNTRANSFER => true, CURLOPT_HEADER => true,
            CURLOPT_TIMEOUT => 12, CURLOPT_COOKIE => $this->sesion, CURLOPT_PROXY => '']);
        if ($datos !== null) {
            curl_setopt_array($curl, [CURLOPT_POST => true,
                CURLOPT_POSTFIELDS => http_build_query($datos + ['token' => $this->token])]);
        }
        return $curl;
    }

    public function leer(CurlHandle $curl, string|false $salida): array
    {
        if ($salida === false) {
            throw new RuntimeException(curl_error($curl));
        }
        $tamano = curl_getinfo($curl, CURLINFO_HEADER_SIZE);
        $cabeceras = substr($salida, 0, $tamano);
        if (preg_match('/^Set-Cookie: (FRANKREPARTO02=[^;\r\n]+)/mi', $cabeceras, $cookie)) {
            $this->sesion = $cookie[1];
        }
        preg_match('/^Location: ([^\r\n]+)/mi', $cabeceras, $location);
        return ['codigo' => curl_getinfo($curl, CURLINFO_RESPONSE_CODE),
            'location' => $location[1] ?? '', 'cuerpo' => substr($salida, $tamano)];
    }

    public function pedir(string $ruta = '/', ?array $datos = null): array
    {
        $curl = $this->solicitud($ruta, $datos);
        $respuesta = $this->leer($curl, curl_exec($curl));
        curl_close($curl);
        return $respuesta;
    }

    public function post(array $datos): array
    {
        return $this->pedir('/', $datos);
    }
}
