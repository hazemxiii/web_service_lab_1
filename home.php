<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/css/bootstrap.min.css" integrity="sha384-MCw98/SFnGE8fJT3GXwEOngsV7Zt27NXFoaoApmYm81iuXoPkFOJwJ8ERdknLPMO" crossorigin="anonymous">
    <title>Lab 1</title>
</head>
<body>
    <div class='page'>
    <h1>Products</h1>
    <div class="container">
    <?php
    require 'vendor/autoload.php';
    $client = new GuzzleHttp\Client();
    $response = $client->request('GET', 'https://dummyjson.com/products');
    $products = json_decode($response->getBody(), true);
    foreach ($products['products'] as $product) {
        echo '<div class="card" style="width: 18rem;">';
        echo '<a href="product-details.php?id=' . $product['id'] . '&title=' . $product['title'] . '">';
        echo '<img class="card-img-top" src="' . $product['thumbnail'] . '" alt="Card image cap">';
        echo '</a>';
        echo '<div class="card-body">';
        echo '<a href="product-details.php?id=' . $product['id'] . '&title=' . $product['title'] . '">';
        echo '<h5 class="card-title">' . $product['title'] . '</h5>';
        echo '</a>';
        echo '<p class="card-text">' . $product['description'] . '</p>';
        echo '<p class="card-text">$' . $product['price'] . '</p>';
        echo '<p class="card-text">Rating: ' . $product['rating'] . '</p>';
        echo '</div>';
        echo '</div>';
    }
    ?>
    </div>
    </div>
</body>
</html>