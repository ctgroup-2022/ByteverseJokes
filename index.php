<?php
// Fetch joke from API dynamically
$api_url = "https://v2.jokeapi.dev/joke/Any?type=single&amount=1"; // Fetch single joke

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $api_url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$response = curl_exec($ch);
curl_close($ch);

$joke = "Sorry! Could not fetch a joke.";

if ($response) {
    $data = json_decode($response, true);
    if (isset($data['joke'])) {
        $joke = $data['joke'];
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Random Indian Joke</title>
<style>
body {
    font-family: 'Arial', sans-serif;
    background: #fff3e6;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    margin: 0;
}
.container {
    text-align: center;
    background: #ffffff;
    padding: 40px;
    border-radius: 15px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.2);
    max-width: 600px;
}
h1 {
    color: #ff4e88;
    margin-bottom: 30px;
}
p {
    font-size: 1.2rem;
    color: #333;
    margin-bottom: 30px;
}
button {
    padding: 12px 25px;
    font-size: 1rem;
    background-color: #ff4e88;
    border: none;
    color: white;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.3s ease;
}
button:hover {
    background-color: #ff1a66;
}
</style>
</head>
<body>
<div class="container">
    <h1>Random Indian Joke</h1>
    <p><?php echo htmlspecialchars($joke); ?></p>
    <form method="get">
        <button type="submit">Get Another Joke</button>
    </form>
</div>
</body>
</html>
