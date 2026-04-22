<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/css/bootstrap.min.css" integrity="sha384-MCw98/SFnGE8fJT3GXwEOngsV7Zt27NXFoaoApmYm81iuXoPkFOJwJ8ERdknLPMO" crossorigin="anonymous">
    <title><?php echo $_GET['title']; ?></title>
</head>
<body>
    <div class='page'>
        <a href="home.php">Back to Products</a>
    <?php
    require 'vendor/autoload.php';
    $client = new GuzzleHttp\Client();
    $response = $client->request('GET', 'https://dummyjson.com/products/' . $_GET['id']);
    $product = json_decode($response->getBody(), true);
    echo '<div class="card span-width">';
    echo '<img class="card-img-top" style="width: 18rem;" src="' . $product['thumbnail'] . '" alt="Card image cap">';
    echo '<div class="card-body">';
    echo '<h5 class="card-title">' . $product['title'] . '</h5>';
    echo '<p class="card-text">' . $product['description'] . '</p>';
    echo '<p class="card-text">$' . $product['price'] . '</p>';
    echo '<p class="card-text">Rating: ' . $product['rating'] . '</p>';
    echo '<p class="card-text">Stock: ' . $product['stock'] . '</p>';
    if(isset($product['brand'])){
        echo '<p class="card-text">Brand: ' . $product['brand'] . '</p>';
    }
        echo '<p class="card-text">Category: ' . $product['category'] . '</p>';
    echo '</div>';
    echo '</div>';
    ?>
    </div>
</body>
</html>