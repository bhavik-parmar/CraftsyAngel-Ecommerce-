<?php
// You can pull from DB, but here’s a static example:
include 'dbconn.php';
session_start();

$categories = [
    "bags"        => "bags.php",
    "Bag"         => "bags.php",
    "Bags"        => "bags.php",
    "bag"        => "bags.php",

    "Cake toppers"  => "cake_topper.php",
    "cake toppers" => "cake_topper.php",
    "Cake Toppers" => "cake_topper.php",
    "CakeToppers" => "cake_topper.php",
    "caketoppers" => "cake_topper.php",
    "Cake topper"  => "cake_topper.php",
    "cake topper" => "cake_topper.php",
    "Cake Topper" => "cake_topper.php",
    "CakeTopper" => "cake_topper.php",
    "caketopper" => "cake_topper.php",


    "Hair clip"   => "hair_clip.php",
    "hair clips"  => "hair_clip.php",
     "hair clip"   => "hair_clip.php",
    "Hair Clips"  => "hair_clip.php",
    "HairClip"    => "hair_clip.php",
    "hairClip"    => "hair_clip.php",
    "Hair Clip"   => "hair_clip.php",
    "hairclip"    => "hair_clip.php",
   


    "Home Decor"  => "home_decor.php",
    "homedecor"   => "home_decor.php",
     "Home decor"  => "home_decor.php",
    "home Decor"  => "home_decor.php",
    "HomeDecor" => "home_decor.php",
    "Home Decors"  => "home_decor.php",
    "homedecors"   => "home_decor.php",
     "Home decors"  => "home_decor.php",
    "home Decors"  => "home_decor.php",
    "HomeDecors" => "home_decor.php",
    "Homedecore" => "home_decor.php",
    "homeDecor" => "home_decor.php",
    "home decor"  => "home_decor.php",
    


    "Rainbows"   => "rainbow.php",
    "rainbow"    => "rainbow.php",
    "Rainbow"    => "rainbow.php",
    "rainbows"   => "rainbow.php",


   "Keychains" => "keychain.php",
    "keychain"  => "keychain.php",
    "Keychain"  => "keychain.php",
    "keychains" => "keychain.php",


    "Nursary"   => "nursery.php",
    "nursery"   => "nursery.php",
    "Nursery"   => "nursery.php",
    "Nursaries" => "nursery.php",
    "nursaries" => "nursery.php",
    "Nurseries" => "nursery.php",

    "Plant Hanging"   => "plant_hanging.php",
    "plant hanging"   => "plant_hanging.php",
    "PlantHanging"   => "plant_hanging.php",
    "planthanging"   => "plant_hanging.php",
    "Plant Hangings"   => "plant_hanging.php",
    "plant hangings"   => "plant_hanging.php",
    "PlantHangs"   => "plant_hanging.php",
    "planthangs"   => "plant_hanging.php",
    "Plant hanger"   => "plant_hanging.php",
    "plant hanger"   => "plant_hanging.php",
    "Plant Hanger"   => "plant_hanging.php",
    "planthanger"   => "plant_hanging.php",
    "plantHangers"   => "plant_hanging.php",
    "PlantHangers" => "plant_hanging.php",
    "Plant hanging"   => "plant_hanging.php",
    "plant Hanging"   => "plant_hanging.php",
    "plant Hanger"   => "plant_hanging.php",

];

if (isset($_GET['q'])) {
    $q = preg_replace('/\s+/', ' ', trim($_GET['q']));

    if (isset($categories[$q])) {
        header("Location: " . $categories[$q]);
        exit;
    } else {
        echo "<script>alert('Not Found!'); window.history.back();</script>";
    }
}
?>
