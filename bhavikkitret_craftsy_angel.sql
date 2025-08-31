-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Aug 31, 2025 at 07:45 AM
-- Server version: 8.0.42-cll-lve
-- PHP Version: 8.4.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `bhavikkitret_craftsy_angel`
--

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `product_id` int NOT NULL,
  `quantity` int NOT NULL DEFAULT '1',
  `color` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `personalize_name` varchar(5) DEFAULT NULL,
  `personalize_message` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `category`
--

CREATE TABLE `category` (
  `id` int NOT NULL,
  `category` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `category`
--

INSERT INTO `category` (`id`, `category`) VALUES
(1, 'Bag'),
(2, 'Cake-Topper'),
(3, 'Hair-Clip'),
(4, 'Home-Decor'),
(5, 'Keychain'),
(6, 'Nursary'),
(7, 'Plant-Hanging'),
(8, 'Rainbow');

-- --------------------------------------------------------

--
-- Table structure for table `newsletter`
--

CREATE TABLE `newsletter` (
  `id` int NOT NULL,
  `email` varchar(255) NOT NULL,
  `subscribed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `newsletter`
--

INSERT INTO `newsletter` (`id`, `email`, `subscribed_at`) VALUES
(1, 'bhavikp12102@gmail.com', '2025-08-25 06:16:12'),
(2, 'uday@gmail.com', '2025-08-25 06:17:22'),
(3, 'demo1234@gmail.com', '2025-08-25 06:19:00'),
(4, 'bhavikpoojainfotech@gmail.com', '2025-08-28 04:02:34');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `first_name` varchar(255) NOT NULL,
  `last_name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `country` varchar(100) NOT NULL,
  `address1` varchar(255) NOT NULL,
  `address2` varchar(255) DEFAULT NULL,
  `city` varchar(100) NOT NULL,
  `state` varchar(100) NOT NULL,
  `zip` varchar(20) NOT NULL,
  `order_notes` text,
  `grand_total` decimal(10,2) NOT NULL,
  `order_date` datetime NOT NULL,
  `status` enum('Pending','Processing','Delivered','Cancelled','Accepted') NOT NULL DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `first_name`, `last_name`, `email`, `phone`, `country`, `address1`, `address2`, `city`, `state`, `zip`, `order_notes`, `grand_total`, `order_date`, `status`) VALUES
(1, 1, 'Bhavik ', 'Parmar', 'bhavikpoojainfotech@gmail.com', '6352459632', 'India', 'Kandavali seri', 'Voluptas et expedita', 'vadodara', '', '370051', 'no', 1500.00, '2025-08-29 09:32:54', 'Cancelled');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int NOT NULL,
  `order_id` int NOT NULL,
  `product_id` int NOT NULL,
  `quantity` int NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `color` varchar(50) DEFAULT NULL,
  `personalize_name` varchar(5) NOT NULL,
  `personalize_message` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `quantity`, `price`, `total`, `color`, `personalize_name`, `personalize_message`) VALUES
(1, 1, 4, 1, 1500.00, 1500.00, '#023020', '', '');

-- --------------------------------------------------------

--
-- Table structure for table `product`
--

CREATE TABLE `product` (
  `id` int NOT NULL,
  `catid` int NOT NULL,
  `subcatid` int NOT NULL,
  `pname` varchar(255) NOT NULL,
  `upc` varchar(255) NOT NULL,
  `sdesc` text NOT NULL,
  `ldesc` longtext NOT NULL,
  `pthumb` varchar(255) NOT NULL,
  `pimage` varchar(255) NOT NULL,
  `pimage2` varchar(255) NOT NULL,
  `pimage3` varchar(255) NOT NULL,
  `pimage4` varchar(255) NOT NULL,
  `pimage5` varchar(255) NOT NULL,
  `quantity` varchar(100) NOT NULL,
  `availability` enum('yes','no','','') NOT NULL,
  `delivery_time` varchar(100) NOT NULL,
  `colors` varchar(500) NOT NULL,
  `status` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `product`
--

INSERT INTO `product` (`id`, `catid`, `subcatid`, `pname`, `upc`, `sdesc`, `ldesc`, `pthumb`, `pimage`, `pimage2`, `pimage3`, `pimage4`, `pimage5`, `quantity`, `availability`, `delivery_time`, `colors`, `status`) VALUES
(1, 1, 1, 'Macrame Bottle Carrier', '200', '<p>\r\n	Carry and gift your favorite wine in style with this eco-friendly handmade macram&eacute; bottle holder. Perfect for picnics, parties, and gifting.</p>\r\n', '<p>\r\n	Elevate your wine gifting and carrying experience with our <strong data-end=\"601\" data-start=\"562\">Handmade Macram&eacute; Wine Bottle Holder</strong>. Expertly crafted from high-quality cotton cord, this boho-style accessory is designed to hold and display wine bottles securely while adding a rustic charm.</p>\r\n', 'bottel-min.png', '1-min.png', '', '', '', '', '1', 'yes', '3 Days', 'red,white,Pink', 1),
(2, 1, 2, 'Macramé Clutch Bag', '800', '<p>\r\n	Beautifully handcrafted macram&eacute; clutch purse with a rustic wooden button, perfect for parties, casual outings, and gifting.</p>\r\n', '<p data-end=\"769\" data-start=\"487\">\r\n	Make a bold fashion statement with our <strong data-end=\"559\" data-start=\"526\">Handmade Macram&eacute; Clutch Purse</strong>, a unique blend of artistry and practicality. Crafted from premium cotton cord, each clutch features intricate knotting, playful fringes, and a rustic wooden button closure, giving it a truly boho-chic vibe.</p>\r\n<p data-end=\"1014\" data-start=\"771\">\r\n	Available in vibrant color combinations, these clutches are designed to complement both traditional and modern outfits. Lightweight yet durable, they&rsquo;re perfect for carrying your essentials such as phone, money, cards, and small accessories.</p>\r\n', '2-min.png', '2-min.png', '5-min.png', '6-min.png', '', '', '1', 'yes', '5 Days', 'red,Pink,blue,brown', 1),
(3, 1, 2, 'Rainbow Zipper Pouch', '500', '<p>\r\n	Cute and colorful handmade pouch with a rainbow design, perfect for storing money, cosmetics, stationery, or daily essentials</p>\r\n', '<p data-end=\"774\" data-start=\"509\">\r\n	Brighten up your day with our <strong data-end=\"577\" data-start=\"539\">Handmade Rainbow Embroidered Pouch</strong> &ndash; a fun, vibrant, and practical accessory. Crafted from durable cotton fabric, this pouch features a beautifully stitched rainbow with pom-pom clouds, making it both eye-catching and functional.</p>\r\n<p data-end=\"1099\" data-start=\"776\">\r\n	The secure zipper closure ensures your essentials are safe, while the compact size makes it easy to carry in a handbag, school bag, or while traveling. Perfect for kids, teens, and adults alike, this pouch can be used for multiple purposes &ndash; as a coin purse, makeup pouch, stationery case, or a cute gift for a loved one.</p>\r\n', '3-min.png', '3-min.png', '4-min.png', '', '', '', '1', 'yes', '5 Days', 'red,Pink,white,yellow,green', 1),
(4, 1, 3, 'Rainbow Cotton Tote', '1500', '<p>\r\n	Eco-friendly handmade cotton tote bag with a colorful rainbow design. Spacious, durable, and perfect for daily use, shopping, or travel.</p>\r\n', '<p data-end=\"761\" data-start=\"508\">\r\n	Carry positivity and style wherever you go with our <strong data-end=\"589\" data-start=\"560\">Handmade Rainbow Tote Bag</strong>. Crafted from sturdy cotton fabric, this eco-friendly tote is designed with a vibrant rainbow patchwork and decorative details that make it stand out from ordinary bags.</p>\r\n<p data-end=\"1046\" data-start=\"763\">\r\n	Its spacious interior and comfortable shoulder straps make it perfect for everyday use &mdash; whether you&rsquo;re heading to work, shopping, college, or a casual outing. The durable cotton build ensures long-lasting use, while the colorful rainbow adds a playful, cheerful vibe to your look.</p>\r\n', '4-min.png', '7-min.png', '8-min.png', '9-min.png', '', '', '1', 'yes', '10 Days', 'Black,Brown ,#000080, #023020', 1),
(5, 1, 3, 'Macramé Fringe Tote', '800', '<p>\r\n	Stylish handmade cotton tote bag with macram&eacute; fringe in vibrant red and yellow. Spacious, eco-friendly, and perfect for daily use or outings.</p>\r\n', '<p data-end=\"807\" data-start=\"544\">\r\n	Step up your style game with our <strong data-end=\"606\" data-start=\"577\">Handmade Macram&eacute; Tote Bag</strong>, a perfect fusion of sustainability and fashion. Made from durable cotton fabric, this tote features an eye-catching macram&eacute; fringe panel in vibrant red and yellow tones, giving it a chic boho vibe.</p>\r\n<p data-end=\"1063\" data-start=\"809\">\r\n	Its roomy design makes it ideal for carrying everyday essentials &mdash; from books, laptop, and groceries to travel must-haves. Lightweight yet strong, this eco-friendly bag is a sustainable alternative to plastic bags, making it both practical and stylish.</p>\r\n', '5-min.png', '10-min.png', '11-min.png', '12-min.png', '', '', '1', 'yes', '8 Days', 'pink,white,yellow', 1),
(6, 1, 0, 'Macramé  Bag', '800', '<p>\r\n	Chic handmade macram&eacute; sling bag with mustard and cream woven design. Lightweight, durable, and perfect for casual outings or daily use.</p>\r\n', '<p data-end=\"773\" data-start=\"513\">\r\n	Elevate your everyday look with our <strong data-end=\"579\" data-start=\"549\">Handmade Macram&eacute; Sling Bag</strong>, designed with a beautiful blend of mustard yellow and cream cotton cords. Featuring intricate hand-knotting, stylish fringes, and a sturdy strap, this bag is both functional and fashionable.</p>\r\n<p data-end=\"1007\" data-start=\"775\">\r\n	Its compact yet spacious design makes it perfect for carrying essentials such as phone, wallet, keys, and small accessories. The crossbody style ensures hands-free comfort, making it ideal for casual outings, travel, or daily use.</p>\r\n', '6-min.png', '13-min.png', '14-min.png', '15-min.png', '', '', '1', 'yes', '6 Days', 'Yellow,Orange,Pink,Blue', 1),
(7, 2, 0, 'Rainbow Name Cake Topper', '500', '<p>\r\n	Colorful handmade rainbow d&eacute;cor with customizable name option. Perfect for kids&rsquo; cake Topper as a thoughtful gift.</p>\r\n', '<p data-end=\"813\" data-start=\"541\">\r\n	Bring joy, color, and creativity into your space with our <strong data-end=\"643\" data-start=\"599\">Handmade Personalized Rainbow Name D&eacute;cor</strong>. Carefully crafted with vibrant cotton cords and delicate lace detailing, this rainbow decoration can be customized with any name, making it truly unique and personal.</p>\r\n<p data-end=\"1069\" data-start=\"815\">\r\n	Whether used as a wall hanging, door nameplate, or table prop, this piece adds a cheerful touch to nurseries, kids&rsquo; rooms, and party decorations. Its lightweight design and bright colors make it an eye-catching yet charming addition to any d&eacute;cor theme.</p>\r\n', '7-min.png', '16-min.png', '', '', '', '', '1', 'yes', '4 Days', 'red,white,Pink,Yellow', 1),
(8, 3, 0, 'Red Macramé Hairclip', '200', '<p>\r\n	Beautiful handmade macram&eacute; hairclips with red fringe design. Stylish, lightweight, and perfect for parties, casual wear, and gifting.</p>\r\n', '<p data-end=\"752\" data-start=\"482\">\r\n	Add a touch of boho elegance to your hairstyle with our <strong data-end=\"568\" data-start=\"538\">Handmade Macram&eacute; Hairclips</strong>. Crafted with soft cotton cords in a vibrant red shade, these clips feature intricate knotting and playful fringes, set on sturdy golden bases that ensure a secure and stylish hold.</p>\r\n<p data-end=\"978\" data-start=\"754\">\r\n	Perfect for both kids and adults, these hair accessories can instantly elevate your look &mdash; whether you&rsquo;re dressing up for a festive occasion, styling your hair for college, or adding a unique touch to your everyday outfit.</p>\r\n', '8-min.png', '18-min.png', '19-min.png', '20-min.png', '24-min.png', '', '1', 'yes', '6 Days', 'red,Pink,white,Purple', 1),
(9, 3, 0, 'Macramé Moon & Stars Hairclip', '300', '<p>\r\n	Elegant handmade macram&eacute; hairclip with soft pink fringe and a golden crescent moon &amp; stars clip base. Perfect for parties, casual wear, and gifting.</p>\r\n', '<p data-end=\"844\" data-start=\"565\">\r\n	Add a celestial touch to your hairstyle with our <strong data-end=\"648\" data-start=\"614\">Handmade Macram&eacute; Moon Hairclip</strong>. Featuring delicate macram&eacute; knotting in a soft blush pink, finished with playful fringes, this clip sits beautifully on a golden crescent moon and star base, making it a truly unique accessory.</p>\r\n<p data-end=\"1082\" data-start=\"846\">\r\n	Lightweight and comfortable to wear, this hairclip is perfect for both kids and adults. Whether you&rsquo;re styling your hair for a festive celebration, a casual day out, or a special event, this piece adds charm and elegance to your look.</p>\r\n', '9-min.png', '21-min.png', '22-min.png', '23-min.png', '24-min.png', '', '1', 'yes', '3 Days', 'red,white,Pink', 1),
(10, 4, 4, 'Macramé Napkin Holders', '900', '<p>\r\n	Beautiful handmade macram&eacute; napkin rings with wooden loops in pink and cream. Perfect for adding a boho charm to your dining table.</p>\r\n', '<p data-end=\"844\" data-start=\"533\">\r\n	Elevate your dining experience with our <strong data-end=\"606\" data-start=\"573\">Handmade Macram&eacute; Napkin Rings</strong>, designed to bring a touch of boho elegance to your table setting. Crafted with soft cotton cords in pink and cream hues, each piece is intricately knotted and attached to a sturdy wooden ring, creating a rustic yet sophisticated look.</p>\r\n<p data-end=\"1091\" data-start=\"846\">\r\n	Ideal for family dinners, festive gatherings, or special occasions, these napkin holders are both decorative and functional. They not only keep your napkins neatly in place but also serve as eye-catching table accents that impress your guests.</p>\r\n', '10-min.png', '25-min.png', '26-min.png', '27-min.png', '28-min.png', '', '1', 'yes', '10 Days', 'Pink,Light Blue,red,purple', 1),
(11, 4, 5, 'Aqua Blue Macrame Table Runner', '1500', '<p>\r\n	This <b>handcrafted table runner</b> combines a soft, cotton fabric with a beautiful <b>botanical print</b> and an intricate, <b>aqua blue macrame fringe</b>. It&#39;s the perfect accent piece to add a touch of bohemian charm and elegant texture to your dining table, coffee table, or console.</p>\r\n', '<p>\r\n	Add a unique, artistic touch to your home decor with this exquisite bohemian-style table runner. The center features a clean, off-white cotton fabric adorned with a subtle and elegant <b>pine tree print</b> in a soothing teal hue. What truly makes this piece stand out is the stunning, handmade <b>macrame fringe</b> at each end. The fringe is crafted from high-quality cotton rope in a vibrant aqua blue, creating a luxurious texture and a pop of color.</p>\r\n', '11-min.png', '29-min.png', '30-min.png', '31-min.png', '', '', '1', 'yes', '7 Days', 'Aqua blue,White,red,yellow', 1),
(12, 4, 6, 'Handmade Cotton Macrame Drink Coaster', '600', '<p>\r\n	This <b>handcrafted macrame coaster</b> features a beautiful <b>two-tone design</b> in soft pink and natural off-white. The intricate woven pattern adds a touch of bohemian flair and texture to your tabletop, while the fringed ends give it a cozy, artisanal feel. Perfect for protecting surfaces from drink rings with a pop of style</p>\r\n', '<p>\r\n	Elevate your coffee table or desk with this unique, <b>bohemian-style macrame coaster</b>. Each one is meticulously <b>handwoven</b> from high-quality, durable cotton cord, ensuring it&#39;s not only stylish but also functional. The eye-catching design features a lovely combination of <b>soft pink and creamy off-white</b> that will complement a variety of home decor styles, from modern to rustic.</p>\r\n', '12-min.png', '32-min.png', '33-min.png', '', '', '', '1', 'yes', '3 Days', 'Pink,Aqua blue', 1),
(13, 4, 7, 'Macrame Wall Hanging', '1200', '<p>\r\n	Bring a piece of London home with this charming <b>macrame wall hanging</b>. Featuring a vibrant <b>red double-decker bus</b> woven into a striking blue sky background, this piece is finished with a stylish <b>macrame fringe</b> in a natural cream color. It&#39;s the perfect way to add a playful yet sophisticated travel-themed touch to any room.</p>\r\n', '<p>\r\n	Add a unique, global accent to your living space with this beautifully <b>handcrafted wall hanging</b>. The piece features a detailed and colorful woven tapestry showcasing the iconic <b>London double-decker bus</b> against a bright blue sky, with the word &quot;LONDON&quot; creatively spelled out on the bus. The intricate woven design is balanced by a simple, elegant <b>macrame fringe</b> at the bottom, which adds a soft, bohemian texture to the overall look.</p>\r\n', '13-min.png', '34-min.png', '35-min.png', '36-min.png', '37-min.png', '38-min.png', '1', 'yes', '10 Days', 'red,purple,Pink,Aqua blue,Yellow', 1),
(14, 5, 0, 'Pink & White Macrame Keychain', '600', '<p>\r\n	Add a touch of bohemian style to your keys or bag with this <b>handcrafted macrame keychain</b>. Featuring a beautiful <b>two-tone design</b> in soft pink and natural off-white, this accessory is finished with a stylish tassel and a durable antique brass clasp. It&rsquo;s the perfect blend of fashion and function.</p>\r\n', '<p>\r\n	Elevate your everyday accessories with this beautiful and unique <b>macrame keychain</b>. Each piece is meticulously <b>handwoven</b> from high-quality, durable cotton cord, showcasing a lovely woven pattern that&#39;s both intricate and stylish. The delightful color combination of <b>soft pink and creamy off-white</b> adds a subtle pop of color and a bohemian vibe to anything it&#39;s attached to.</p>\r\n', '15-min.png', '40-min.png', '41-min.png', '', '', '', '1', 'yes', '5 Days', 'red,white,Pink', 1),
(15, 5, 0, ' Macrame Rainbow Keychain', '500', '<p>\r\n	This adorable <b>macrame rainbow keychain</b> is a burst of color and charm. It features a handwoven rainbow design in bright, cheerful colors, complete with a tiny <b>ladybug charm</b> and fluffy pom-poms. The <b>personalized name beads</b> make it a truly unique and thoughtful gift for anyone.</p>\r\n', '<p>\r\n	Brighten up your keys, bag, or backpack with this whimsical and <b>handcrafted macrame rainbow keychain</b>. Each piece is lovingly made by hand, creating a soft and textured rainbow arch in beautiful, vibrant colors. What makes this charm so special is its personalized touch&mdash;the <b>name beads</b> can be customized to feature any name, making it an ideal gift for a child&#39;s backpack or a personalized accessory for a friend.</p>', '17-min.png', '17-min.png', '', '', '', '', '1', 'yes', '5 Days', 'pink,white,Yellow,red,blue', 1),
(16, 6, 0, 'Custom Name Nursery Decor', '2000', '<p>\r\n	This exquisite <b>macrame wall hanging</b> combines a beautiful floral-inspired wreath with a cheerful, customized rainbow. The central <b>macrame rainbow</b> features your child&#39;s name, tiny floral details, and soft pom-poms, all framed by a delicate wreath in lovely pink and blue tones. It&#39;s a perfect personalized addition to a nursery, bedroom, or playroom.</p>\r\n', '<p>\r\n	Adorn your little one&#39;s room with this charming and personalized <b>macrame wall art</b>. This piece is a beautiful fusion of a two-toned <b>macrame wreath</b> in soft pink and blue, encircling a delightful <b>macrame rainbow</b>. The rainbow is a true centerpiece, featuring a vibrant arc of colors, fluffy pom-poms, and miniature floral accents. The most special detail is the inclusion of a customizable name, making it a unique keepsake for a baby shower or birthday.</p>\r\n', '18-min.png', '48.png', '49.png', '50.png', '', '', '1', 'yes', '5 Days', 'red,Pink,Aqua blue,Yellow', 1),
(17, 6, 0, 'Macrame Rainbow Wall Banner', '1100', '<p>\r\n	This charming, <b>handcrafted wall banner</b> combines an intricate macrame background with a cheerful rainbow. The centerpiece is a soft, padded rainbow arch in pastel pink, white, and blue, customized with your child&#39;s name in wooden beads. It&#39;s the perfect personalized touch for a nursery, kid&#39;s room, or playroom.</p>\r\n', '<p>\r\n	Add a unique, personalized piece of art to any room with this delightful <b>macrame wall banner</b>. This piece is a beautiful blend of texture and color, featuring a backdrop of intricate <b>blue macrame knots</b> and a playful fringe at the bottom. The star of the show is the central <b>3D macrame rainbow</b>, which pops out with its soft, stuffed design and lovely pastel colors.</p>\r\n', '19-min.png', '51-min.png', '52-min.png', '53-min.png', '', '', '1', 'yes', '6 Days', 'pink,blue,purple', 1),
(18, 6, 0, 'Macrame Rainbow Wall Hanging', '900', '<p>\r\n	This enchanting <b>macrame rainbow wall hanging</b> is a beautiful piece of art for any room. It features a striking rainbow in deep, vibrant colors, decorated with playful, colorful <b>pom-poms</b> and whimsical <b>wooden charms</b> of a mushroom and a ladybug. The soft macrame fringe at the bottom adds a touch of bohemian flair.</p>\r\n', '<p>\r\n	Bring a burst of color and a sense of wonder into your home with this unique, <b>handcrafted macrame rainbow</b>. Made with love and attention to detail, this piece features a densely wrapped rainbow in rich shades of blue, purple, pink, and orange. The design is full of delightful details, including soft, fluffy <b>pom-poms</b> in various sizes and colors that are nestled along the arches and sides.</p>\r\n', '20-min.png', '54-min.png', '55-min.png', '56-min.png', '', '', '1', 'yes', '6 Days', 'Pink,purple', 1),
(19, 7, 0, 'Macrame Hanging Planter', '1100', '<p>\r\n	This <b>handcrafted macrame plant hanger</b> is the perfect way to add a touch of bohemian style to your walls. Made from high-quality mustard yellow cotton cord, this hanger features a <b>wooden ring</b> for easy mounting and a tightly woven basket to hold a small plant or succulent. It&rsquo;s ideal for bringing a little bit of green into a cozy space.</p>\r\n', '<p>\r\n	Elevate your indoor greenery with this beautiful and unique <b>macrame hanging planter</b>. This piece is meticulously <b>handwoven</b> from soft, durable cotton cord in a rich mustard yellow, a color that adds warmth and a modern feel to any decor. The hanger features a sturdy <b>wooden ring</b> at the top, making it simple to hang on a wall hook or from the ceiling.</p>\r\n', '21-min.png', '57-min.png', '58-min.png', '59-min.png', '60-min.png', '', '1', 'yes', '5 Days', 'Yellow,green,blue', 1),
(20, 7, 0, 'Macrame Hanging Basket Planter', '1500', '<p>\r\n	This unique <b>macrame plant hanger</b> features a woven basket with an intricate starburst pattern, adding a rustic and natural touch to your decor. The basket is suspended by a <b>hand-knotted macrame cord</b> in a lovely multi-colored yarn, creating a beautiful blend of texture and style. Perfect for displaying your favorite plants indoors.</p>\r\n', '<p>\r\n	Elevate your indoor garden with this charming and rustic <b>woven basket plant hanger</b>. This piece stands out with its beautiful and functional design. The centerpiece is a lightweight <b>wooden basket</b> with a detailed, laser-cut starburst pattern that creates a beautiful play of light and shadow. The basket is securely held by a <b>handmade macrame hanger</b> crafted from a colorful, multi-toned cotton yarn, adding a subtle pop of color and a soft, bohemian vibe.</p>\r\n', '22-min.png', '61-min.png', '62-min.png', '63-min.png', '', '', '1', 'yes', '5 Days', 'Black,red,blue', 1),
(21, 8, 0, 'Pastel Macrame Rainbow with Pom-Poms', '1400', '<p>\r\n	This delightful <b>macrame rainbow wall hanging</b> is a beautiful piece of art for a nursery or child&#39;s room. It features a soft, pastel-colored rainbow arch with a decorative lace trim, along with a tiny bee and a sun charm. The playful, fluffy pom-poms add a whimsical touch.</p>\r\n', '<p>\r\n	Bring a touch of bohemian charm and sunshine into any room with this exquisite <b>handmade macrame rainbow</b>. This piece is a true work of art, featuring a soft, padded rainbow arch in beautiful pastel shades of yellow, pink, and off-white. The base of the rainbow is decorated with delicate <b>lace trim</b>, giving it a refined and elegant touch.</p>\r\n', '23-min.png', '64-min.png', '66-min.png', '65-min.png', '', '', '1', 'yes', '6 Days', 'pink,red,purple', 1),
(22, 8, 0, 'Handmade Floral & Bunny Macrame Rainbow', '1500', '<p>\r\n	This whimsical <b>macrame rainbow wall hanging</b> is a true delight. It features a padded rainbow in classic bright colors, with charming embellishments like a <b>little bunny</b>, a cluster of <b>miniature flowers</b>, and fluffy pom-poms. The delicate lace trim and soft fringe at the base give it a beautiful, handcrafted feel.</p>\r\n', '<p>\r\n	Bring a touch of whimsy and joy into any room with this exquisite <b>handmade macrame rainbow</b>. This unique piece features a plush, padded rainbow arch with vibrant, classic rainbow colors that add a cheerful pop to any decor. The bottom of the rainbow is decorated with a delicate <b>lace trim</b> and a natural macrame fringe, blending bohemian style with a touch of elegance.</p>\r\n', '24-min.png', '67-min.png', '68-min.png', '69-min.png', '70-min.png', '65-min.png', '1', 'yes', '8 Days', 'red,Pink,Yellow,blue', 1),
(23, 8, 0, 'Macrame Bunny Face Wall Hanging', '1200', '<p>\r\n	This adorable <b>macrame bunny face</b> is a charming piece of handmade decor. The design features a circular face in vibrant pink and blue, with sweet little ears and a face made from soft cotton cord. It&#39;s perfect for adding a playful, whimsical touch to a nursery or a child&#39;s room.</p>\r\n', '<p>\r\n	Add a cute and cozy accent to your little one&#39;s room with this delightful <b>handmade macrame bunny wall hanging</b>. This piece is carefully crafted with high-quality cotton cord, creating a soft, textural work of art. The bunny&#39;s face is a beautifully coiled circle in <b>vibrant pink and soft blue</b>, with matching ears that give it a whimsical, cheerful look.</p>\r\n', '25-min.png', '73-min.png', '72-min.png', '71-min.png', '', '', '1', 'yes', '10 Days', 'Pink,Yellow', 1);

-- --------------------------------------------------------

--
-- Table structure for table `subcategory`
--

CREATE TABLE `subcategory` (
  `id` int NOT NULL,
  `cid` int NOT NULL,
  `subcategory` varchar(255) NOT NULL,
  `status` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `subcategory`
--

INSERT INTO `subcategory` (`id`, `cid`, `subcategory`, `status`) VALUES
(1, 1, 'Bottel-Holder', 1),
(2, 1, 'Pouch-Bag', 1),
(3, 1, 'Tote-Bag', 1),
(4, 4, 'Napkeen-Holder', 1),
(5, 4, 'Table-Runner', 1),
(6, 4, 'Tea-Coster', 1),
(7, 4, 'Wall-Hanging', 1);

-- --------------------------------------------------------

--
-- Table structure for table `user1`
--

CREATE TABLE `user1` (
  `id` int NOT NULL,
  `user_id` varchar(255) NOT NULL,
  `paswd` varchar(255) NOT NULL,
  `dtime` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `user1`
--

INSERT INTO `user1` (`id`, `user_id`, `paswd`, `dtime`) VALUES
(1, 'darshan', '0ba98e92c9cf558bcfaf290d5c4e04f9', '2024-01-03 04:20:19'),
(2, 'akash', '11e00e729243870b2ea1fdb788cd2d0e', '2024-01-11 09:14:24'),
(3, 'info@kara-tz.net', '90626935809bdbb418833673405f8039', '2020-09-11 07:33:17'),
(4, 'bhavik', '21b23f9bc6a96c54d4d30d34cc714b1f', '2025-08-06 07:12:41');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `username` varchar(255) NOT NULL,
  `fname` varchar(100) NOT NULL,
  `address` varchar(255) DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `state` varchar(100) DEFAULT NULL,
  `zip` varchar(20) DEFAULT NULL,
  `country` varchar(100) DEFAULT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `gender` tinyint(1) NOT NULL DEFAULT '0' COMMENT '1 = Mr, 2 = Mrs',
  `birthday` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `fname`, `address`, `city`, `state`, `zip`, `country`, `email`, `phone`, `password`, `gender`, `birthday`) VALUES
(1, 'Bhavik', 'Bhavik Parmar', NULL, NULL, NULL, NULL, NULL, 'bhavikpoojainfotech@gmail.com', '6352459632', 'c1e71faee60b297b9961c828997b1bf6', 0, '');

-- --------------------------------------------------------

--
-- Table structure for table `wishlist`
--

CREATE TABLE `wishlist` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `product_id` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `category`
--
ALTER TABLE `category`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `newsletter`
--
ALTER TABLE `newsletter`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `product`
--
ALTER TABLE `product`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `subcategory`
--
ALTER TABLE `subcategory`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user1`
--
ALTER TABLE `user1`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `wishlist`
--
ALTER TABLE `wishlist`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `category`
--
ALTER TABLE `category`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `newsletter`
--
ALTER TABLE `newsletter`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `product`
--
ALTER TABLE `product`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `subcategory`
--
ALTER TABLE `subcategory`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `user1`
--
ALTER TABLE `user1`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `wishlist`
--
ALTER TABLE `wishlist`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `cart`
--
ALTER TABLE `cart`
  ADD CONSTRAINT `cart_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `cart_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `product` (`id`);

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `product` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
