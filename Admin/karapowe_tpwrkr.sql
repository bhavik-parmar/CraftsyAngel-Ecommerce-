-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jan 03, 2024 at 04:13 AM
-- Server version: 8.0.35-cll-lve
-- PHP Version: 8.1.26

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `karapowe_tpwrkr`
--

-- --------------------------------------------------------

--
-- Table structure for table `category`
--

CREATE TABLE `category` (
  `cat_id` int NOT NULL,
  `cat_name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `category`
--

INSERT INTO `category` (`cat_id`, `cat_name`) VALUES
(35, 'CUTTER'),
(36, 'DRILL'),
(37, 'GRINDER'),
(38, 'OTHER PRODUCTS'),
(39, 'SANDER'),
(40, 'SAW');

-- --------------------------------------------------------

--
-- Table structure for table `enquiry`
--

CREATE TABLE `enquiry` (
  `eid` int NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(40) NOT NULL,
  `contact` varchar(20) NOT NULL,
  `enq` varchar(10000) NOT NULL,
  `date` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `enquiry`
--

INSERT INTO `enquiry` (`eid`, `name`, `email`, `contact`, `enq`, `date`) VALUES
(1, 'test', 'kaushik@poojahosting.info', '1234567891', 'test', '2015-06-01 11:30:54'),
(2, 'kaushik', 'kaushik@poojahosting.info', '1234567891', 'ababa', '2015-06-01 11:32:41'),
(3, 'kaushik', 'kaushik@poojahosting.info', '1234567891', 'fffffff', '2015-06-01 11:37:15'),
(4, 'kaushik', 'kaushik@poojahosting.info', '1234567891', 'aaa', '2015-06-01 11:41:07'),
(5, 'Gabriel', 'gabrielshewere@gmail.com', '0785418543', 'Please I am from Trade waves Investment Co.LTD we are dealing with clearing and forwarding I would like to come to your office to explain more about our costs please advice me when I will have a meeting.', '2015-07-21 09:26:13'),
(6, 'Pallab Dutta India', 'orgamok@rediffmail.com', 'Lipisi Enterprise In', 'Sir,\r\nWe are makers of best quality electronic circuit board (PCB). We manufacture all types of PCB as per buyers diagram and spscifications. We also do the work of converting LED into Solar PCB. We offer quality product at the most competitive price. We hope you will give us an opportunity to prove our efficiency.\r\nIn case you require any further clarification please feel free to contact us . Please give us an appointment date so that one of our representative can visit your office for a face to face discussion with you regarding this matter.\r\nWe hope to establish a fruitful business relation with you. \r\n', '2015-08-12 01:42:50'),
(7, 'Neale Parish', 'nealeparish@yahoo.co.uk', '0754980798', 'Hello \r\nWould like a price quote DS18 DVB2 Drill and 18V grinder if you have \r\nAlso 4 inch grinder  13mm chuck electric drill \r\nregards\r\nNeale ', '2016-04-10 03:20:28'),
(8, 'Miranda Wang', 'toptul-sales03@mail.rotar.com.tw', '22715989', 'Hello! Good day!\r\nThis is TOPTUL team,Here we are kindly invite you to learn TOPTUL tools from TAIWAN\r\nit could be comparable with famous brand from America or Europe.\r\nFor industrial maintenance, automotive workshops, mining industry,heave duty industry and all kind of mechanical services,\r\nyou may take TOPTUL.\r\nmoreover,it will be our pleasure to learn the needs from you and we want to cooperate with potential company.\r\nTOPTUL will to be your best worker partner!\r\n\r\nWebsite: www.toptul.com\r\nThank you and look forward to hearing from you.\r\ntoptul-sales03@mail.rotar.com.tw', '2016-06-27 02:54:13'),
(9, 'feisal ', 'feisal84ahmed@gmail.com', '', 'Hi, I would like to purchase 10 FDV12V ref 02.\r\ncan you please quote me a price.\r\n\r\nkind regards.\r\nfeisal ahmed ', '2016-11-08 15:31:58'),
(10, 'Honest', 'honest.octa@gmail.com', '0714105847', 'I would like to know the prices of your product but am in tabora.general all products but mostly wood working ones..', '2017-03-12 14:45:26'),
(11, 'Christopher ', 'c.t.garmey@hotmail.co.uk', '', 'Hi could you give me prices on your mitre saws ', '2017-09-09 08:43:37'),
(12, 'Akash', 'sagar@poojainfotech.in', '9429433226', 'dsddssddsds', '2018-10-22 10:12:31'),
(13, 'LUCKY PHAKATHI ', 'lucky.phakathi@metabo.co.za', '+27832007854', 'good morning ,\r\nmy name is lucky phakathi from Metabo Powertools in South AFrica ,we looking for the distributor of our powertools in your country ,any person to engage with in regards to this. hope you find this in order ', '2020-06-09 06:42:23'),
(14, 'Ibrahim Abduljabbar', 'abdullah_abduljabar@yemen.net.ye', '00967711919650', 'Dear \r\nHope you are fine.\r\nI am very interested in your products. Please send me an email .\r\nBest regard \r\nIbrahim Abduljabbar ', '2020-07-16 07:46:34');

-- --------------------------------------------------------

--
-- Table structure for table `kdmn_logn`
--

CREATE TABLE `kdmn_logn` (
  `id` int NOT NULL,
  `uname` varchar(50) NOT NULL,
  `upass` varchar(100) NOT NULL,
  `email` varchar(50) NOT NULL,
  `mobile` varchar(255) NOT NULL,
  `timestamp` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `kdmn_logn`
--

INSERT INTO `kdmn_logn` (`id`, `uname`, `upass`, `email`, `mobile`, `timestamp`) VALUES
(1, 'kara-pooja', '47a3bb299db7e851f404b1b31ebd730b', 'support@poojahosting.info', '9925229450', '2018-10-22 10:04:52'),
(2, 'darshan', 'b36cc1c0fc5851a11e3dac83efccf98b', 'darshan@poojainfotech.in', '9429433226', '2018-10-22 10:41:35');

-- --------------------------------------------------------

--
-- Table structure for table `product`
--

CREATE TABLE `product` (
  `pid` int NOT NULL,
  `pcat` int NOT NULL,
  `psid` int NOT NULL DEFAULT '0',
  `pname` varchar(100) NOT NULL,
  `psize` int NOT NULL,
  `pdescp` varchar(200) NOT NULL,
  `pimage` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `product`
--

INSERT INTO `product` (`pid`, `pcat`, `psid`, `pname`, `psize`, `pdescp`, `pimage`) VALUES
(310, 36, 0, '', 0, '', 'up (2).php'),
(312, 36, 0, '', 0, '', 'FDV12V2-6.jpg'),
(314, 36, 0, '', 0, '', 'bupn3-6.jpg'),
(315, 36, 0, '', 0, '', 'd13-6.jpg'),
(316, 36, 0, '', 0, '', 'd10yb-6.jpg'),
(317, 36, 0, '', 0, '', 'Dv18v-6.jpg'),
(318, 36, 0, '', 0, '', 'FDV18VB2-6.jpg'),
(319, 36, 0, '', 0, '', 'Vtv16-6.jpg'),
(320, 36, 0, '', 0, '', 'vtp16a-6.jpg'),
(321, 36, 0, '', 0, '', 'DC120V-6.jpg'),
(322, 36, 0, '', 0, '', 'WR14vB-6.jpg'),
(323, 36, 0, '', 0, '', 'Dh24PB3-6.jpg'),
(324, 36, 0, '', 0, '', 'DH26PB-6.jpg'),
(325, 36, 0, '', 0, '', 'Pr25b -6.jpg'),
(326, 36, 0, '', 0, '', 'dh30pc2-6.jpg'),
(327, 36, 0, '', 0, '', 'pr38e-6.jpg'),
(328, 36, 0, '', 0, '', 'Dh40mr-6.jpg'),
(329, 36, 0, '', 0, '', 'DH45MR-6.jpg'),
(330, 36, 0, '', 0, '', 'DH50MR-6.jpg'),
(331, 36, 0, '', 0, '', 'DB3DL-6.jpg'),
(332, 36, 0, '', 0, '', 'DS7DF-6.jpg'),
(333, 36, 0, '', 0, '', 'DS9DVF3-6.jpg'),
(334, 36, 0, '', 0, '', 'Ds12Dvf3-6.jpg'),
(335, 36, 0, '', 0, '', 'Dv12DV-6.jpg'),
(336, 36, 0, '', 0, '', 'ds18dvb2-6.jpg'),
(337, 36, 0, '', 0, '', 'Bm25-6.jpg'),
(338, 36, 0, '', 0, '', 'B13S-6.jpg'),
(339, 40, 0, '', 0, '', 'C10FCE2-6.jpg'),
(340, 40, 0, '', 0, '', 'C12FCH-6.jpg'),
(341, 40, 0, '', 0, '', 'C10fsb-6.jpg'),
(342, 40, 0, '', 0, '', 'cd12f-6.jpg'),
(343, 40, 0, '', 0, '', 'Cr13v-6.jpg'),
(344, 40, 0, '', 0, '', 'C7SS-6.jpg'),
(345, 40, 0, '', 0, '', 'c7-6.jpg'),
(346, 40, 0, '', 0, '', 'C9U2-6.jpg'),
(347, 40, 0, '', 0, '', 'C9Sa2-6.jpg'),
(348, 40, 0, '', 0, '', 'CS350A-6.jpg'),
(349, 40, 0, '', 0, '', 'fcj65s3-6.jpg'),
(350, 40, 0, '', 0, '', 'cj110mv-6.jpg'),
(351, 37, 0, '', 0, '', 'g10sr3-6.jpg'),
(352, 37, 0, '', 0, '', 'pda100m-6.jpg'),
(353, 37, 0, '', 0, '', 'G10st-6.jpg'),
(354, 37, 0, '', 0, '', 'G12SS-6.jpg'),
(355, 37, 0, '', 0, '', 'G12SR3-6.jpg'),
(356, 37, 0, '', 0, '', 'G12S2-6.jpg'),
(357, 37, 0, '', 0, '', 'G13SB3-6.jpg'),
(358, 37, 0, '', 0, '', 'G18SS-6.jpg'),
(359, 37, 0, '', 0, '', 'g18se3-6.jpg'),
(362, 37, 0, '', 0, '', 'g18mr-6.jpg'),
(363, 37, 0, '', 0, '', 'g23ss-6.jpg'),
(364, 37, 0, '', 0, '', 'G23SR-6.jpg'),
(365, 37, 0, '', 0, '', 'g23sc3-6.jpg'),
(366, 37, 0, '', 0, '', 'G23Mr-6.jpg'),
(367, 37, 0, '', 0, '', 'g23se2-6.jpg'),
(368, 37, 0, '', 0, '', 'GP13-6.jpg'),
(369, 37, 0, '', 0, '', 'GP2-6.jpg'),
(370, 37, 0, '', 0, '', 'ldu 4-6.jpg'),
(371, 37, 0, '', 0, '', 'sat180-6.jpg'),
(372, 37, 0, '', 0, '', 'sp18sb-6.jpg'),
(373, 37, 0, '', 0, '', 'Sp18va-6.jpg'),
(374, 36, 0, '', 0, '', 'PH40F-6.jpg'),
(375, 36, 0, '', 0, '', 'H45mr-6.jpg'),
(376, 36, 0, '', 0, '', 'h50-6.jpg'),
(377, 36, 0, '', 0, '', 'Ph65A-6.jpg'),
(378, 35, 0, '', 0, '', 'cm4sb2-6.jpg'),
(379, 35, 0, '', 0, '', 'CC14SF-6.jpg'),
(380, 35, 0, '', 0, '', 'CC16SA-6.jpg'),
(381, 35, 0, '', 0, '', 'cc16sb-6.jpg'),
(383, 38, 0, '', 0, '', 'Cn16sa-6.jpg'),
(384, 38, 0, '', 0, '', 'CE16SA-6.jpg'),
(386, 38, 0, '', 0, '', 'w6vm4-6.jpg'),
(387, 38, 0, '', 0, '', 'W6V4-6.jpg'),
(388, 39, 0, '', 0, '', 'sv13yb-6.jpg'),
(389, 39, 0, '', 0, '', 'sv12sd-6.jpg'),
(390, 39, 0, '', 0, '', 'sb8v2-6.jpg'),
(391, 39, 0, '', 0, '', 'sb110-6.jpg'),
(392, 38, 0, '', 0, '', 'm12v2-6.jpg'),
(393, 38, 0, '', 0, '', 'rb40va-6.jpg'),
(394, 38, 0, '', 0, '', 'P20SB-6.jpg'),
(395, 38, 0, '', 0, '', 'p20Sa2-6.jpg'),
(396, 38, 0, '', 0, '', 'F30A-6.jpg'),
(397, 38, 0, '', 0, '', 'Ut8V-6.jpg'),
(398, 35, 0, '', 0, '', 'vb13y-6.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `subcategory`
--

CREATE TABLE `subcategory` (
  `sid` int NOT NULL,
  `cid` int NOT NULL,
  `name` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `category`
--
ALTER TABLE `category`
  ADD PRIMARY KEY (`cat_id`);

--
-- Indexes for table `enquiry`
--
ALTER TABLE `enquiry`
  ADD PRIMARY KEY (`eid`);

--
-- Indexes for table `kdmn_logn`
--
ALTER TABLE `kdmn_logn`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `product`
--
ALTER TABLE `product`
  ADD PRIMARY KEY (`pid`);

--
-- Indexes for table `subcategory`
--
ALTER TABLE `subcategory`
  ADD PRIMARY KEY (`sid`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `category`
--
ALTER TABLE `category`
  MODIFY `cat_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT for table `enquiry`
--
ALTER TABLE `enquiry`
  MODIFY `eid` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `kdmn_logn`
--
ALTER TABLE `kdmn_logn`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `product`
--
ALTER TABLE `product`
  MODIFY `pid` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=399;

--
-- AUTO_INCREMENT for table `subcategory`
--
ALTER TABLE `subcategory`
  MODIFY `sid` int NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
