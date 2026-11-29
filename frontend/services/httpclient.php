<?php

require_once(__DIR__ . "/../loader/load-env.php");

class HttpClient {
    private static ?string $baseUrl = null;

    private static function getBaseUrl(): string {
        if (!self::$baseUrl)
            self::$baseUrl = $_ENV["BASE_URL"];
        return self::$baseUrl;
    }

    public static function get(string $path): array {
        return self::request("GET", $path);
    }

    public static function post(string $path, array $body = []): array {
        return self::request("POST", $path, $body);
    }

    public static function put(string $path, array $body = []): array {
        return self::request("PUT", $path, $body);
    }

    public static function delete(string $path, array $body = []): array {
        var_dump(json_encode($body));
        return self::request("DELETE", $path, $body);
    }

    private static function request(string $method, string $path, array $body = []): array {
        $ch = curl_init(self::getBaseUrl() . $path);
        
        $headers = [ 'Content-Type: application/json', 'Accept: application/json' ];
        
        if(isset($_SESSION["token"]))
            $headers[] = 'Authorization: ' . $_SESSION["token"];


        curl_setopt_array($ch, [
            CURLOPT_CUSTOMREQUEST   => $method,
            CURLOPT_POSTFIELDS      => $body ? json_encode($body) : false,
            CURLOPT_HTTPHEADER      => $headers,
            CURLOPT_RETURNTRANSFER  => true,
            CURLOPT_TIMEOUT         => 10
        ]);

        $response = curl_exec($ch);
        $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);

        $data = json_decode($response, true);

        if ($status >= 400) {
            if (isset($data["noToken"])) {
                header("location: /");
                exit();
            }
            else {
                throw new RuntimeException($data['error'] ?? "HTTP $status");
            }
        }

        return $data;
    }
}