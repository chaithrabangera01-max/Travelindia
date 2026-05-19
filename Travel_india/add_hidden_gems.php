<?php
require_once 'config/db.php';

$gems = [
    [
        'location' => 'Meghalaya (Mawlynnong & Cherrapunji)',
        'description' => 'Explore the mystical double-decker living root bridges of Cherrapunji, stay in Mawlynnong (voted Asia\'s cleanest village), and swim in the crystal-clear Dawki River.',
        'price' => 19500,
        'duration' => '4N / 5D',
        'category' => 'Adventure',
        'image_url' => 'kerala.jpeg,kerala.jpeg,kerala.jpeg,kerala.jpeg,kerala.jpeg'
    ],
    [
        'location' => 'Spiti Valley (Himachal Pradesh)',
        'description' => 'Drive through the rugged cold deserts of Spiti, visit the ancient Key Monastery, send letters from the world\'s highest post office at Hikkim, and camp near Chandratal Lake.',
        'price' => 22000,
        'duration' => '5N / 6D',
        'category' => 'Adventure',
        'image_url' => 'ladakh.jpeg,ladakh.jpeg,ladakh.jpeg,ladakh.jpeg,ladakh.jpeg'
    ],
    [
        'location' => 'Gokarna Beaches (Karnataka)',
        'description' => 'Trek across pristine half-moon beaches, watch breathtaking sunsets from rocky cliffs, stay in eco-friendly beach shacks, and enjoy pure coastal tranquility.',
        'price' => 10500,
        'duration' => '2N / 3D',
        'category' => 'Honeymoon',
        'image_url' => 'goa.jpeg,goa.jpeg,goa.jpeg,goa.jpeg,goa.jpeg'
    ],
    [
        'location' => 'Hampi Ruins (Karnataka)',
        'description' => 'Travel back in time among the magnificent boulder-strewn ruins of the ancient Vijayanagara Empire. Enjoy coracle boat rides and climb Matanga hill for epic sunsets.',
        'price' => 13000,
        'duration' => '3N / 4D',
        'category' => 'Family',
        'image_url' => 'jaipur.jpeg,jaipur.jpeg,jaipur.jpeg,jaipur.jpeg,jaipur.jpeg'
    ],
    [
        'location' => 'Lakshadweep Islands',
        'description' => 'Step onto untouched powdery white-sand islands, kayak across shallow turquoise lagoons, snorkel with friendly sea turtles in vibrant coral reefs, and experience paradise.',
        'price' => 35000,
        'duration' => '5N / 6D',
        'category' => 'Honeymoon',
        'image_url' => 'goa.jpeg,goa.jpeg,goa.jpeg,goa.jpeg,goa.jpeg'
    ],
    [
        'location' => 'Ziro Valley (Arunachal Pradesh)',
        'description' => 'Uncover the lush pine-clad slopes and unique paddy-cum-fish farming valleys of Arunachal. Meet the warm Apatani tribe and discover their rich, musical culture.',
        'price' => 21500,
        'duration' => '4N / 5D',
        'category' => 'Adventure',
        'image_url' => 'manali.jpeg,manali.jpeg,manali.jpeg,manali.jpeg,manali.jpeg'
    ]
];

$added_count = 0;
foreach ($gems as $g) {
    $loc = mysqli_real_escape_string($conn, $g['location']);
    $desc = mysqli_real_escape_string($conn, $g['description']);
    $price = $g['price'];
    $dur = mysqli_real_escape_string($conn, $g['duration']);
    $cat = mysqli_real_escape_string($conn, $g['category']);
    $img = mysqli_real_escape_string($conn, $g['image_url']);

    $sql = "INSERT INTO tours (location, description, price, duration, category, image_url) 
            VALUES ('$loc', '$desc', $price, '$dur', '$cat', '$img')";
    if (mysqli_query($conn, $sql)) {
        $added_count++;
    }
}

echo "SUCCESSFULLY ADDED " . $added_count . " BREATHTAKING HIDDEN GEMS OF INDIA TO YOUR CATALOG!\n";
?>
