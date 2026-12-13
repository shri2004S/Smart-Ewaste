<?php
function uploadPDF($localFilePath){
    $curl = curl_init();

    curl_setopt_array($curl, [
        CURLOPT_URL => "https://file.io/?expires=1d", // auto delete after 1 day
        CURLOPT_POST => true,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POSTFIELDS => [
            "file" => new CURLFile($localFilePath)
        ],
    ]);

    $response = curl_exec($curl);
    curl_close($curl);

    $data = json_decode($response, true);
    return $data["link"] ?? null;
}
?>
