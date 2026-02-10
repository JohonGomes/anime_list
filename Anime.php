<?php
class Anime {
    
    // Método para buscar o Top Animes
    public function getTopAnimes() {
        // Endpoint da Jikan API (v4)
        $url = "https://api.jikan.moe/v4/top/anime";

        $ch = curl_init();

        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        // User-Agent é obrigatório em algumas APIs para não ser bloqueado
        curl_setopt($ch, CURLOPT_USERAGENT, 'MeuProjetoDidatico/1.0');

        $resposta = curl_exec($ch);

        // Transforma o JSON em Array PHP
        return json_decode($resposta, true);
    }
}
?>