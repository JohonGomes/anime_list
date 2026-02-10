<?php
class Filme {
    // Sua chave vai aqui (nunca mostre ela publicamente!)
    private $api_key = '58f877121fb1cdd833cade4f6f4bb827'; 

    // Método para buscar filmes populares
    public function getPopulares() {
        // Endpoint: O endereço onde pedimos a lista de filmes
        // language=pt-BR garante que venha traduzido
        $url = "https://api.themoviedb.org/3/movie/popular?api_key=" . $this->api_key . "&language=pt-BR&page=1";

        // Iniciando o cURL (o mensageiro do PHP)
        $ch = curl_init();

        // Configurações do pedido
        curl_setopt($ch, CURLOPT_URL, $url); // Para onde vai?
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true); // Devolve a resposta pra mim, não imprime na tela
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // Ignora verificação SSL (útil em localhost)

        // Executa o pedido
        $resposta = curl_exec($ch);
    

        // O TMDB devolve um texto em formato JSON. 
        // Precisamos transformar isso em um Array do PHP para poder usar.
        return json_decode($resposta, true);
    }
}
?>