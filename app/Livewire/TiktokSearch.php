<?php

namespace App\Livewire;

use Livewire\Component;

class TiktokSearch extends Component
{
    public $username = '';
    public $userData = null;
    public $posts = [];
    public $error = null;

    private $apiKey = '8036ae1804msha3a2732d77ca2a9p114b76jsncf670f903d30';

    public function search()
    {
        $this->error = null;
        $this->userData = null;
        $this->posts = [];

        if (empty($this->username)) {
            $this->error = 'Username tidak boleh kosong!';
            return;
        }

        $curl = curl_init();
        curl_setopt_array($curl, [
            CURLOPT_URL => 'https://tiktok-api23.p.rapidapi.com/api/user/info?uniqueId=' . $this->username,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CUSTOMREQUEST => 'GET',
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json',
                'x-rapidapi-host: tiktok-api23.p.rapidapi.com',
                'x-rapidapi-key: ' . $this->apiKey
            ],
        ]);
        $response = curl_exec($curl);
        curl_close($curl);

        $data = json_decode($response, true);
        dd($data);
    }

    public function refreshPost($index)
    {
        $postId = $this->posts[$index]['id'];

        $curl = curl_init();
        curl_setopt_array($curl, [
            CURLOPT_URL => 'https://tiktok-api23.p.rapidapi.com/api/post/detail?videoId=' . $postId,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CUSTOMREQUEST => 'GET',
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json',
                'x-rapidapi-host: tiktok-api23.p.rapidapi.com',
                'x-rapidapi-key: ' . $this->apiKey
            ],
        ]);
        $response = curl_exec($curl);
        curl_close($curl);

        $data = json_decode($response, true);

        if (isset($data['stats'])) {
            $stats = $data['stats'];
            $this->posts[$index]['like']     = $stats['diggCount'];
            $this->posts[$index]['komentar'] = $stats['commentCount'];
            $this->posts[$index]['share']    = $stats['shareCount'];
            $this->posts[$index]['simpan']   = $stats['collectCount'];
            $this->posts[$index]['views']    = $stats['playCount'];
        }
    }

    public function render()
    {
        return view('livewire.tiktok-search')
            ->layout('layouts.app');
    }
}
