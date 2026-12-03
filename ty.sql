-- phpMyAdmin SQL Dump
-- version 4.7.9
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 17, 2018 at 07:45 PM
-- Server version: 10.1.31-MariaDB
-- PHP Version: 7.2.3

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ty`
--

-- --------------------------------------------------------

--
-- Table structure for table `booking`
--

CREATE TABLE `booking` (
  `book_id` int(20) NOT NULL,
  `car_id` int(10) NOT NULL,
  `cust_email` varchar(100) NOT NULL,
  `cost` varchar(10) NOT NULL,
  `inicost` varchar(10) NOT NULL,
  `d_o_b` date NOT NULL,
  `d_o_r` date NOT NULL,
  `status` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `booking`
--

INSERT INTO `booking` (`book_id`, `car_id`, `cust_email`, `cost`, `inicost`, `d_o_b`, `d_o_r`, `status`) VALUES
(1, 3, 'sharifa', '4000', '1600', '2018-09-11', '2018-09-13', 'Cancelled'),
(2, 3, 'sharifa', '4000', '1600', '2018-09-11', '2018-09-13', 'Cancelled'),
(3, 3, 'sharifa', '4000', '1600', '2018-09-11', '2018-09-13', 'Cancelled'),
(4, 3, 'sree@example.com', '4000', '1600', '2018-09-12', '2018-09-14', 'Cancelled'),
(5, 4, 'sree@example.com', '2010', '804', '2018-09-14', '2018-09-15', 'Completed'),
(6, 3, 'sharifa', '2000', '800', '2018-09-14', '2018-09-15', 'Cancelled'),
(7, 3, 'sharifa', '2000', '800', '2018-09-11', '2018-09-12', 'Completed'),
(8, 2, 'sharifa', '2000', '800', '2018-09-14', '2018-09-15', 'Completed'),
(9, 3, 'sharifa', '4000', '1600', '2018-09-17', '2018-09-19', 'Completed');

-- --------------------------------------------------------

--
-- Table structure for table `car`
--

CREATE TABLE `car` (
  `car_id` int(10) NOT NULL,
  `car_name` varchar(25) NOT NULL,
  `brand` varchar(25) NOT NULL,
  `category` varchar(50) NOT NULL,
  `quantity` int(50) NOT NULL,
  `rental_rate` int(200) NOT NULL,
  `details` varchar(500) NOT NULL,
  `car_img` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `car`
--

INSERT INTO `car` (`car_id`, `car_name`, `brand`, `category`, `quantity`, `rental_rate`, `details`, `car_img`) VALUES
(2, 'Renault Kwid', 'Renault', 'Hatchback', 4, 2000, 'The Renault Kwid is an entry-level crossover produced by the French car manufacturer Renault, initially intended for the Indian market. The production version was unveiled in May 2015. A concept version was previously unveiled in February 2014. A revised Brazilian version was put into production in 2017.', 'car_images/kwid.jpg'),
(3, 'Maruti Alto K10', 'Maruti Suzuki', 'Hatchback', 4, 2000, ' Alto K10 Maruti Suzuki India then launched a K10-powered version of the second generation Alto on 3 November 2014. Introduced at a base price of Rs. 3.06 Lakh, the next gen Alto K10 comes with multiple exterior and interiors updates, however mechanically it remains same. The car is a somewhat upgraded version of the Alto 800  ', 'car_images/k10.png'),
(4, 'Hyundai i10', 'Hyundai', 'Hatchback', 4, 2010, 'The Hyundai i10 is a city car produced by the South Korean manufacturer Hyundai since 2007. It replaced the Hyundai Atos in the model lineup, and is available only with a five door hatchback body style. The second generation of the car was presented in August 2013 and released in the beginning of 2014. A slightly larger version, developed for the Asian market, was released in September 2013 as the Grand i10.', 'car_images/hyundaii10.jpg'),
(5, 'Tata Tiago', 'TATA', 'Hatchback', 4, 2500, 'The Tata Tiago is a hatchback car made by Tata Motors in India since 2016. It is derived from the Tata Kite project, has either Tata\'s new 1.2 l (73 cu in) inline-triple Tata Revotron petrol engine, or a 1.05 l (64 cu in) inline-triple diesel engine, called the Revotorq. It has 5-speed transmission, available as either a manual or automatic.', 'car_images/TataTiago.jpg'),
(6, 'Tata Tigor', 'TATA', 'Sedan', 4, 3000, 'The Tata Tigor is a subcompact sedan manufactured by Tata Motors in India based on the previous Tata Tiago. It was launched in India in March 2017.', 'car_images/tatatigor.jpg'),
(7, 'Honda Amaze', 'Honda', 'Sedan', 4, 3500, 'The Honda Amaze is a 4-door sedan produced by Honda. It is the sedan version of the Brio hatchback. It followed the same design as the Brio until 2018. Honda launched the Amaze in India in April 2013 and was developed at Honda R&D Asia Pacific Co., Ltd. located in Bangkok, Thailand. The Amaze is available in petrol and diesel engine.', 'car_images/HondaAmaze.jpg'),
(8, 'Hyundai Verna', 'Hyundai', 'Sedan', 4, 3500, 'Hyundai Verna  is a subcompact car produced by Hyundai. In Australia, the first generation models carried over the Hyundai Excel name used by the Accent\'s predecessor. The Accent was replaced in 2000 by the Hyundai Verna in South Korea, although most international markets, including the USA, retained the \"Accent\" name.', 'car_images/verna.jpg'),
(9, 'Honda City', 'Honda', 'Sedan', 4, 4500, ' The Honda City is a subcompact car which has been produced by the Japanese manufacturer Honda since 1981.\r\n\r\nOriginally made for the Japanese, European and Australasian markets, the subcompact City 3-door hatchback was retired in 1994 after the second generation. ', 'car_images/hondacity.jpg'),
(10, 'Mahindra KUV100 NXT', 'Mahindra', 'SUV', 4, 5000, 'Mahindra KUV100 (pronounced as KUV one double O), where \'KUV\' stands for \'Kool Utility Vehicle\' is a compact-Mini sport utility vehicle automobile designed and manufactured by the Indian Mahindra & Mahindra.', 'car_images/mahindra.jpg'),
(11, 'Tata Nexon', 'TATA', 'SUV', 4, 5100, 'The Tata Nexon is a subcompact, front-wheel drive crossover 3.99 meters long with a five-door body; first debut as a prototype exhibited at the New Delhi Motor Show in 2014. The final model was presented in 2016. It is Tata\'s first compact crossover.', 'car_images/tatanexon.jpg'),
(12, 'Ford Ecosport', 'Ford', 'SUV', 4, 5200, ' The Ford EcoSport (pronounced ek-ho sport) is a subcompact crossover SUV, originally built in Brazil by Ford Brazil since 2003, at the Camaçari plant. A second generation concept model was launched in 2012, and is also assembled in new factories in India, Thailand, Russia and Romania. The vehicle entered the North American market for the first time in 2017.', 'car_images/fordeco.jpg'),
(13, 'Bolero', 'Mahindra', 'SUV', 4, 5200, ' The Mahindra Bolero is an off-road vehicle produced by Mahindra & Mahindra.\r\n\r\n', 'car_images/bolero.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `customer`
--

CREATE TABLE `customer` (
  `cust_id` int(50) NOT NULL,
  `cust_name` varchar(25) NOT NULL,
  `cust_contact` varchar(20) NOT NULL,
  `cust_email` varchar(50) NOT NULL,
  `cpassword` varchar(255) NOT NULL,
  `cust_add` varchar(700) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `customer`
--

INSERT INTO `customer` (`cust_id`, `cust_name`, `cust_contact`, `cust_email`, `cpassword`, `cust_add`) VALUES
(1, 'Demo User', '9000000001', 'demo1@example.com', '$2y$12$Adf.TinXPBtjhBMTwghf/ebCfBJUihkUviGcO03DBLewJfTVLPM72', '12 Demo Street, Mumbai'),
(2, 'Demo User Two', '9000000002', 'demo2@example.com', '$2y$12$jyxg6E75irNw9zWZOlKTROypvKzj2FJTnK1T.oidblW8fWg7M83uO', '34 Sample Road, Mumbai');

-- --------------------------------------------------------

--
-- Table structure for table `customer_queries`
--

CREATE TABLE `customer_queries` (
  `query_id` int(255) NOT NULL,
  `cust_name` varchar(250) NOT NULL,
  `cust_email` varchar(250) NOT NULL,
  `cust_msg` varchar(65000) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `customer_queries`
--

INSERT INTO `customer_queries` (`query_id`, `cust_name`, `cust_email`, `cust_msg`) VALUES
(1, 'xyz', 'xyz@example.com', 'msg'),
(2, 'xyz', 'xyz@example.com', 'msg'),
(3, 'xyz', 'xyz@example.com', 'msg'),
(4, '', '', 'gaya na'),
(5, 'xhFhz', 'sfd@example.com', 'sdgdzfhgfjh'),
(6, 'xhFhz', 'sfd@example.com', 'sdgdzfhgfjh'),
(7, 'xhFhz', 'sfd@example.com', 'sdgdzfhgfjh');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `type` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `type`) VALUES
(1, 'shukla', '$2y$12$tz3IedNe6xRE/sFrXdaQGevJcqrqWnoF3jjHUi3fj16DZ1vxJbmTO', 'admin'),
(2, 'sharifa', '$2y$12$P.FjMGxtMJ3n2wWf5WMmIuIhPTSkDPuBN9GLtJfGIqWOekDztf0rO', 'customer'),
(3, 'shalu', '$2y$12$o7s7Vr0BievldFOY9/3DnuONLnXmw2cI9EABV5mCdUVVKrz4zCCSu', 'customer'),
(4, 'demo1@example.com', '$2y$12$Z8z8Dx4fYXF9jBtMhzNFc.TNchEjaVPnKpTMQFgbBzS4lmxE7GUiW', 'customer'),
(5, 'demo2@example.com', '$2y$12$g5bkRkstgWZeIC4rqO55me1w0LCuW4nisq9Qhuudm7b0SLAh1x.Wy', 'customer'),
(6, 'shukla1', '$2y$12$4jSZLtA3AsYytxy8VhI9TeEef7miz3K8ijOUj/d/L6.SMnYnW4TJK', ''),
(7, 'shukla2', '$2y$12$xUC8JcwNBdXpoqy93o4P2e/l4dMhnXgVioehK/mIqfEsJEnoRD.PS', 'admin'),
(8, 'shukla3', '$2y$12$bzLEzVhb/1q.z96AuoeODeBfdJQwb5QfsqxbXlcf/tBHqcJUPTTbi', 'admin'),
(9, 'shukla4', '$2y$12$jdQZI4h7iaUPfTdsCLBSG.cTM28Jn/c4A4NHX/q1XJcJiY9yVr29O', 'admin');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `booking`
--
ALTER TABLE `booking`
  ADD PRIMARY KEY (`book_id`),
  ADD UNIQUE KEY `book_id` (`book_id`);

--
-- Indexes for table `car`
--
ALTER TABLE `car`
  ADD PRIMARY KEY (`car_id`),
  ADD UNIQUE KEY `bike_id` (`car_id`);

--
-- Indexes for table `customer`
--
ALTER TABLE `customer`
  ADD PRIMARY KEY (`cust_id`),
  ADD UNIQUE KEY `cust_id` (`cust_id`);

--
-- Indexes for table `customer_queries`
--
ALTER TABLE `customer_queries`
  ADD PRIMARY KEY (`query_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `booking`
--
ALTER TABLE `booking`
  MODIFY `book_id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `car`
--
ALTER TABLE `car`
  MODIFY `car_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `customer`
--
ALTER TABLE `customer`
  MODIFY `cust_id` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `customer_queries`
--
ALTER TABLE `customer_queries`
  MODIFY `query_id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
