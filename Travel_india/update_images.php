<?php
require 'config/db.php';

$all_images = [
    'delhi.jpeg', 'goa.jpeg', 'india_gate.jpeg', 'jaipur.jpeg', 
    'kashmir.jpeg', 'kerala.jpeg', 'ladakh.jpeg', 'manali.jpeg', 
    'mumbai.jpeg', 'taj_mahal.jpeg'
];

$sql = "SELECT id, location FROM tours";
$result = mysqli_query($conn, $sql);
while($row = mysqli_fetch_assoc($result)) {
    $id = $row['id'];
    $loc = strtolower($row['location']);
    
    // Shuffle all images
    shuffle($all_images);
    
    // Bring the relevant image to the front if it exists
    $final_images = [];
    $relevant_image = null;
    foreach($all_images as $img) {
        if (strpos(strtolower($img), $loc) !== false || strpos($loc, str_replace('.jpeg', '', strtolower($img))) !== false) {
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
    mysqli_query($conn, "UPDATE tours SET image_url = '$img_str' WHERE id = $id");
}
echo "Done updating images!";
?>
