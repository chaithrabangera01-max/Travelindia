<?php
require 'config/db.php';

$all_images = [
    'delhi.jpeg', 'goa.jpeg', 'india_gate.jpeg', 'jaipur.jpeg', 
    'kashmir.jpeg', 'kerala.jpeg', 'ladakh.jpeg', 'manali.jpeg', 
    'mumbai.jpeg', 'taj_mahal.jpeg'
];

$tours = [
    // Popular
    [
        'location' => 'Delhi Heritage Tour',
        'description' => 'Explore the rich history of the capital city with visits to the Red Fort, Qutub Minar, India Gate, and the bustling streets of Chandni Chowk.',
        'price' => 12000,
        'duration' => '3N / 4D',
        'category' => 'General'
    ],
    [
        'location' => 'Agra & Taj Mahal',
        'description' => 'Witness the symbol of love, the Taj Mahal, and explore the majestic Agra Fort and Fatehpur Sikri in this glorious historical tour.',
        'price' => 10500,
        'duration' => '2N / 3D',
        'category' => 'General'
    ],
    [
        'location' => 'Royal Jaipur',
        'description' => 'Experience the royalty of the Pink City. Visit the Amber Fort, Hawa Mahal, City Palace, and indulge in traditional Rajasthani cuisine.',
        'price' => 15000,
        'duration' => '4N / 5D',
        'category' => 'Family'
    ],
    [
        'location' => 'Ladakh Expedition',
        'description' => 'Embark on a breathtaking journey through the high passes of Ladakh. Discover Pangong Lake, Nubra Valley, and ancient monasteries.',
        'price' => 35000,
        'duration' => '6N / 7D',
        'category' => 'Adventure'
    ],
    [
        'location' => 'Kerala Backwaters',
        'description' => 'Relax on traditional houseboats traversing the serene backwaters of Alleppey. Enjoy Ayurvedic spas and lush green landscapes.',
        'price' => 22000,
        'duration' => '5N / 6D',
        'category' => 'Honeymoon'
    ],
    // Hidden Gems
    [
        'location' => 'Ziro Valley, Arunachal',
        'description' => 'A hidden paradise famous for its pine-clad hills, lush rice fields, and the unique Apatani tribal culture. Perfect for offbeat travelers.',
        'price' => 18000,
        'duration' => '4N / 5D',
        'category' => 'Adventure'
    ],
    [
        'location' => 'Spiti Valley',
        'description' => 'Known as the "Middle Land", Spiti is a cold desert mountain valley featuring stunning barren landscapes, clear skies, and ancient Buddhist monasteries.',
        'price' => 28000,
        'duration' => '7N / 8D',
        'category' => 'Adventure'
    ],
    [
        'location' => 'Gokarna Beaches',
        'description' => 'A tranquil alternative to Goa, Gokarna offers pristine, untouched beaches like Om Beach and Half Moon Beach, paired with deep spiritual roots.',
        'price' => 14000,
        'duration' => '3N / 4D',
        'category' => 'Honeymoon'
    ],
    [
        'location' => 'Majuli Island',
        'description' => 'The world\'s largest river island located in Assam. Discover vibrant neo-Vaishnavite culture, serene landscapes, and beautiful migratory birds.',
        'price' => 16500,
        'duration' => '3N / 4D',
        'category' => 'General'
    ]
];

foreach ($tours as $t) {
    // Generate image list
    shuffle($all_images);
    $loc = strtolower($t['location']);
    
    $final_images = [];
    $relevant_image = null;
    foreach($all_images as $img) {
        if (strpos($loc, str_replace('.jpeg', '', strtolower($img))) !== false) {
            $relevant_image = $img;
            break;
        }
    }
    
    if ($relevant_image) {
        $final_images[] = $relevant_image;
        foreach($all_images as $img) {
            if ($img != $relevant_image && count($final_images) < 5) {
                $final_images[] = $img;
            }
        }
    } else {
        $final_images = array_slice($all_images, 0, 5);
    }
    
    $img_str = implode(',', $final_images);
    
    // Insert into DB
    $location = mysqli_real_escape_string($conn, $t['location']);
    $description = mysqli_real_escape_string($conn, $t['description']);
    $price = $t['price'];
    $duration = mysqli_real_escape_string($conn, $t['duration']);
    $category = mysqli_real_escape_string($conn, $t['category']);
    
    $sql = "INSERT INTO tours (location, description, price, duration, category, image_url) 
            VALUES ('$location', '$description', $price, '$duration', '$category', '$img_str')";
    
    mysqli_query($conn, $sql);
}

echo "Added " . count($tours) . " new tours!";
?>
