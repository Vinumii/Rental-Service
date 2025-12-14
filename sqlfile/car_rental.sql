-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 05, 2025 at 02:16 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `car_rental`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `UserName` varchar(100) NOT NULL,
  `Password` varchar(100) NOT NULL,
  `updationDate` timestamp NOT NULL DEFAULT '0000-00-00 00:00:00' ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `UserName`, `Password`, `updationDate`) VALUES
(1, 'admin', '0192023a7bbd73250516f069df18b500', '2025-06-16 14:33:02');

-- --------------------------------------------------------

--
-- Table structure for table `booking`
--

CREATE TABLE `booking` (
  `id` int(11) NOT NULL,
  `userEmail` varchar(100) DEFAULT NULL,
  `VehicleId` int(11) DEFAULT NULL,
  `FromDate` varchar(20) DEFAULT NULL,
  `ToDate` varchar(20) DEFAULT NULL,
  `number_of_days` int(11) DEFAULT NULL,
  `PickupTime` time NOT NULL,
  `PickupOutlet` varchar(100) DEFAULT NULL,
  `nic_front` varchar(255) NOT NULL,
  `nic_back` varchar(255) NOT NULL,
  `utility_bill` varchar(255) NOT NULL,
  `message` varchar(255) DEFAULT NULL,
  `PostingDate` timestamp NOT NULL DEFAULT current_timestamp(),
  `RentalType` varchar(10) NOT NULL DEFAULT '''rent''',
  `driver_id` int(11) NOT NULL DEFAULT 0,
  `driver_name` varchar(120) NOT NULL,
  `Payment` varchar(100) DEFAULT NULL,
  `TotalPrice` decimal(10,2) DEFAULT NULL,
  `invoice_pdf` varchar(255) DEFAULT NULL,
  `Status` int(11) DEFAULT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `admin_read` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `booking`
--

INSERT INTO `booking` (`id`, `userEmail`, `VehicleId`, `FromDate`, `ToDate`, `number_of_days`, `PickupTime`, `PickupOutlet`, `nic_front`, `nic_back`, `utility_bill`, `message`, `PostingDate`, `RentalType`, `driver_id`, `driver_name`, `Payment`, `TotalPrice`, `invoice_pdf`, `Status`, `is_read`, `admin_read`) VALUES
(190, 'vinumi@gmail.com', 39, '14/06/2025', '16/06/2025', 2, '07:00:00', 'Katunayake', '684d6b05d73a0_NIC front.png', '684d6b05d73a5_NIC back.jpeg', '684d6b05d73a6_utility bill.jpg', 'I\'ll definitely be there by seven in the morning. So have my order ready.', '2025-06-14 12:28:53', 'rent', 0, '', 'Card Payment', 15000.00, 'admin/uploads/invoices/invoice_190.pdf', 2, 1, 0),
(191, 'vinumi@gmail.com', 37, '18/06/2025', '19/06/2025', 1, '06:30:00', 'Kiribathgoda', '684d6c76aae41_NIC front.png', '684d6c76aae45_NIC back.jpeg', '684d6c76aae46_utility bill.jpg', 'Make all the decorations in the car in blue and pink colours.', '2025-06-14 12:35:02', 'wedding', 0, '', 'Paypal', 52000.00, 'admin/uploads/invoices/invoice_191.pdf', 1, 1, 0),
(211, 'sithira@gmail.com', 47, '05/07/2025', '12/07/2025', 7, '06:30:00', 'Katunayake', '6868c2b466d01_NIC front men.png', '6868c2b466d06_NIC back men.png', '6868c2b466d07_utility bill.jpg', '', '2025-07-05 06:14:12', '1000km', 0, '', 'Cash Payment', 90000.00, 'admin/uploads/invoices/invoice_211.pdf', 1, 1, 0),
(212, 'isuru@gmail.com', 58, '10/07/2025', '10/10/2025', 92, '10:00:00', 'Kiribathgoda', '6868c495b83dd_NIC front men.png', '6868c495b83e1_NIC back men.png', '6868c495b83e2_utility bill.jpg', 'Keep everything in the vehicle maintained. I\'ll come pick up the vehicle in the morning.', '2025-07-05 06:22:13', '3month', 0, '', 'Card Payment', 380000.00, 'admin/uploads/invoices/invoice_212.pdf', 1, 1, 0),
(213, 'isuru@gmail.com', 60, '05/07/2025', '07/07/2025', 2, '09:00:00', 'Kiribathgoda', '6868c5d6104e2_NIC front men.png', '6868c5d6104e6_NIC back men.png', '6868c5d6104e7_utility bill.jpg', '', '2025-07-05 06:27:34', 'hire', 13, 'Ms. Dinithi', 'Paypal', 24000.00, 'admin/uploads/invoices/invoice_213.pdf', 2, 0, 1),
(214, 'isuru@gmail.com', 60, '05/07/2025', '09/07/2025', 4, '09:00:00', 'Kiribathgoda', '6868eed8b9a12_NIC front men.png', '6868eed8b9a16_NIC back men.png', '6868eed8b9a17_utility bill.jpg', '', '2025-07-05 09:22:32', 'hire', 12, 'Mr. Nayana', 'Card Payment', 48000.00, 'admin/uploads/invoices/invoice_214.pdf', 1, 0, 0),
(216, 'chathumi@gmail.com', 57, '06/07/2025', '07/07/2025', 1, '06:30:00', 'Katunayake', '68691758e1c20_NIC front.png', '68691758e1c24_NIC back.jpeg', '68691758e1c25_utility bill.jpg', 'Please arrive at Katunayaka airport by 6.30.', '2025-07-05 12:15:20', 'hire', 13, 'Ms. Dinithi', 'Cash Payment', 12000.00, 'admin/uploads/invoices/invoice_216.pdf', 0, 0, 0);

-- --------------------------------------------------------

--
-- Table structure for table `brands`
--

CREATE TABLE `brands` (
  `id` int(11) NOT NULL,
  `BrandName` varchar(120) NOT NULL,
  `CreationDate` timestamp NULL DEFAULT current_timestamp(),
  `UpdationDate` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `brands`
--

INSERT INTO `brands` (`id`, `BrandName`, `CreationDate`, `UpdationDate`) VALUES
(23, 'Toyota', '2025-06-14 09:36:11', NULL),
(24, 'Mitsubishi', '2025-06-14 09:36:30', NULL),
(25, 'Honda', '2025-06-14 09:36:45', NULL),
(26, 'Mercedes', '2025-06-14 09:37:06', '2025-07-03 13:13:39'),
(27, 'Nissan', '2025-06-14 09:37:27', NULL),
(28, 'BYD', '2025-06-14 09:37:34', NULL),
(29, 'Audi', '2025-06-14 09:37:54', NULL),
(30, 'Mazda', '2025-06-14 09:38:05', '2025-07-05 01:42:20'),
(31, 'Suzuki', '2025-06-14 09:38:24', NULL),
(32, 'Micro', '2025-06-14 09:38:39', NULL),
(33, 'BMW', '2025-06-14 09:38:48', '2025-07-05 01:43:20'),
(34, 'MG', '2025-06-14 09:40:00', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `contact`
--

CREATE TABLE `contact` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `EmailId` varchar(120) DEFAULT NULL,
  `ContactNumber` char(11) DEFAULT NULL,
  `Message` longtext DEFAULT NULL,
  `PostingDate` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `contact`
--

INSERT INTO `contact` (`id`, `name`, `EmailId`, `ContactNumber`, `Message`, `PostingDate`, `status`) VALUES
(11, 'Isuru Sidath', 'isuru@gmail.com', '0775489659', 'Hello admin', '2025-06-15 06:32:51', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `drivers`
--

CREATE TABLE `drivers` (
  `id` int(11) NOT NULL,
  `DriverName` varchar(120) NOT NULL,
  `driver_img` varchar(255) DEFAULT NULL,
  `rating` decimal(3,1) DEFAULT NULL,
  `CreationDate` timestamp NULL DEFAULT current_timestamp(),
  `UpdationDate` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `drivers`
--

INSERT INTO `drivers` (`id`, `DriverName`, `driver_img`, `rating`, `CreationDate`, `UpdationDate`) VALUES
(9, 'Mr. Gunawardhana', 'img/driver_images/driver_6868a81493385_fyj.jpg', 4.3, '2025-06-23 13:33:43', '2025-07-05 00:50:36'),
(10, 'Mr. Sudharshana', 'img/driver_images/driver_68691529609d2_driver_685957afecf31.jpg', 5.0, '2025-06-23 13:33:50', '2025-07-05 08:36:01'),
(12, 'Mr. Nayana', 'img/driver_images/driver_6868c691c7941_afde.jpeg', 3.0, '2025-06-23 14:59:39', '2025-07-05 03:00:41'),
(13, 'Ms. Dinithi', 'img/driver_images/driver_6868a863b779f.jpg', 4.0, '2025-07-05 04:21:55', NULL),
(14, 'Mr. Priyantha', 'img/driver_images/driver_6868a89b03c47.jpg', 5.0, '2025-07-05 04:22:51', NULL),
(15, 'Ms. Sandali', 'img/driver_images/driver_6868c687249e4_pexels-photo-1065084.jpeg', 3.5, '2025-07-05 04:23:47', '2025-07-05 03:00:31'),
(16, 'Mr. Nipuna', 'img/driver_images/driver_6869017501b92.jpg', 3.0, '2025-07-05 10:41:57', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `FullName` varchar(120) DEFAULT NULL,
  `EmailId` varchar(100) DEFAULT NULL,
  `Password` varchar(100) DEFAULT NULL,
  `ContactNo` char(11) DEFAULT NULL,
  `dob` varchar(100) DEFAULT NULL,
  `Address` varchar(255) DEFAULT NULL,
  `ProfilePic` varchar(255) NOT NULL,
  `City` varchar(100) DEFAULT NULL,
  `Country` varchar(100) DEFAULT NULL,
  `RegDate` timestamp NULL DEFAULT current_timestamp(),
  `UpdationDate` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
  `is_blocked` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `FullName`, `EmailId`, `Password`, `ContactNo`, `dob`, `Address`, `ProfilePic`, `City`, `Country`, `RegDate`, `UpdationDate`, `is_blocked`) VALUES
(26, 'Vinumi Sehasna', 'vinumi@gmail.com', 'e10adc3949ba59abbe56e057f20f883e', '0713659845', '13/10/2006', '235, Horton Place, Colombo 7', '684e6684b876e.jpeg', 'Colombo', 'Sri Lanka', '2025-06-14 10:25:31', '2025-06-15 06:21:56', 0),
(27, 'Isuru Sidath', 'isuru@gmail.com', 'e10adc3949ba59abbe56e057f20f883e', '0775489659', '29/10/2003', '32/B Makola South, Makola', '6856445b3dc99.jpeg', 'Kiribathgoda', 'Sri Lanka', '2025-06-15 05:05:56', '2025-07-05 05:47:49', 0),
(28, 'Imasha Prasadini', 'imasha@gmail.com', 'e10adc3949ba59abbe56e057f20f883e', '0714589659', '19/05/1999', '235/B, Kandy Road, Pasyala', '6868bdb78cca6.jpg', 'Pasyala', 'Sri Lanka', '2025-07-05 05:52:28', '2025-07-05 05:54:17', 1),
(29, 'Chathumi Navindi', 'chathumi@gmail.com', 'e10adc3949ba59abbe56e057f20f883e', '0783559696', '01/01/2005', '21/1 Galle Road, Kaluthara', 'user_1751695303_a4fe84f3fd.png', 'Kaluthara', 'Sri Lanka', '2025-07-05 06:01:43', '2025-07-05 06:02:31', 0),
(30, 'Sithira Lakvindu', 'sithira@gmail.com', 'e10adc3949ba59abbe56e057f20f883e', '0774778566', '13/04/2003', '38/A, Peradeniya Road, Kandy', 'user_1751695612_3f7b40a20e.jpeg', 'Kandy', 'Sri Lanka', '2025-07-05 06:06:52', '2025-07-05 06:07:37', 0);

-- --------------------------------------------------------

--
-- Table structure for table `vehicles`
--

CREATE TABLE `vehicles` (
  `id` int(11) NOT NULL,
  `VehiclesTitle` varchar(150) DEFAULT NULL,
  `VehicleType` varchar(100) DEFAULT NULL,
  `VehiclesBrand` int(11) DEFAULT NULL,
  `VehiclesOverview` longtext DEFAULT NULL,
  `PricePerDay` int(11) DEFAULT NULL,
  `PriceWithDriver` int(11) NOT NULL DEFAULT 0,
  `additional_days_price` int(11) NOT NULL,
  `additional_days_price_driver` int(11) NOT NULL,
  `package_price_wedding` int(11) NOT NULL DEFAULT 0,
  `package_price_1000km` int(11) NOT NULL DEFAULT 0,
  `package_price_1month` int(11) NOT NULL DEFAULT 0,
  `package_price_3months` int(11) NOT NULL DEFAULT 0,
  `FuelType` varchar(100) DEFAULT NULL,
  `EngineCapacity` int(11) DEFAULT NULL,
  `ModelYear` int(6) DEFAULT NULL,
  `TransmissionType` varchar(100) DEFAULT NULL,
  `SeatingCapacity` int(11) DEFAULT NULL,
  `DoorCapacity` int(11) DEFAULT NULL,
  `Vimage1` varchar(120) DEFAULT NULL,
  `Vimage2` varchar(120) DEFAULT NULL,
  `Vimage3` varchar(120) DEFAULT NULL,
  `Vimage4` varchar(120) DEFAULT NULL,
  `Vimage5` varchar(120) DEFAULT NULL,
  `AirConditioner` int(11) DEFAULT NULL,
  `ReverseCamera` int(11) DEFAULT NULL,
  `AntiLockBrakingSystem` int(11) DEFAULT NULL,
  `BrakeAssist` int(11) DEFAULT NULL,
  `PowerSteering` int(11) DEFAULT NULL,
  `DriverAirbag` int(11) DEFAULT NULL,
  `PushStart` int(11) DEFAULT NULL,
  `PowerWindows` int(11) DEFAULT NULL,
  `AutoDoor` int(11) DEFAULT NULL,
  `CentralLocking` int(11) DEFAULT NULL,
  `CrashSensor` int(11) DEFAULT NULL,
  `LeatherSeats` int(11) DEFAULT NULL,
  `RegDate` timestamp NOT NULL DEFAULT current_timestamp(),
  `UpdationDate` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `vehicles`
--

INSERT INTO `vehicles` (`id`, `VehiclesTitle`, `VehicleType`, `VehiclesBrand`, `VehiclesOverview`, `PricePerDay`, `PriceWithDriver`, `additional_days_price`, `additional_days_price_driver`, `package_price_wedding`, `package_price_1000km`, `package_price_1month`, `package_price_3months`, `FuelType`, `EngineCapacity`, `ModelYear`, `TransmissionType`, `SeatingCapacity`, `DoorCapacity`, `Vimage1`, `Vimage2`, `Vimage3`, `Vimage4`, `Vimage5`, `AirConditioner`, `ReverseCamera`, `AntiLockBrakingSystem`, `BrakeAssist`, `PowerSteering`, `DriverAirbag`, `PushStart`, `PowerWindows`, `AutoDoor`, `CentralLocking`, `CrashSensor`, `LeatherSeats`, `RegDate`, `UpdationDate`) VALUES
(36, 'Axio', 'Car', 23, 'The Toyota Axio is a popular compact sedan known for its fuel efficiency, reliability, and comfortable ride, making it an excellent choice for daily commutes, business trips, and family outings. With its sleek design, spacious interior, and advanced features, the Axio ensures a smooth and enjoyable driving experience.', 8000, 12000, 75, 100, 16000, 70000, 225000, 650000, 'Petrol', 1500, 2018, 'Automatic', 5, 4, 'axio.jpg', 'axio1.jpg', 'axio2.jpg', 'axio3.jpg', 'axio4.jpg', 1, 1, 1, 0, 1, 1, 1, 1, 0, 1, 0, 0, '2025-06-14 09:54:34', '2025-07-05 05:44:41'),
(37, 'Benz S500', 'Car', 26, 'Rent the Mercedes-Benz S500 and indulge in the ultimate driving experience, featuring a powerful 429 HP turbocharged hybrid engine, handcrafted leather interiors with heated/ventilated seats, cutting-edge dual touchscreen displays, and advanced safety technology. Perfect for executive travel, weddings, or luxury getaways, this flagship sedan combines breathtaking performance with opulent comfort—book now for a journey defined by sophistication and prestige.', 0, 44000, 0, 320, 52000, 0, 0, 0, 'Hybrid', 3000, 2015, 'Automatic', 4, 4, 'benz.jpg', 'benz1.jpg', 'benz2.jpg', 'benz3.jpg', 'benz4.jpg', 1, 1, 1, 1, 1, 1, 1, 1, 0, 1, 1, 1, '2025-06-14 10:06:34', NULL),
(38, 'Hilux', 'SUV', 23, 'The Toyota Hilux is a legendary pickup truck renowned for its unmatched durability, off-road prowess, and versatile performance, making it ideal for adventures, work sites, or heavy-duty hauling. With its robust design, advanced technology, and Toyota’s legendary reliability, the Hilux is built to conquer any terrain while keeping you comfortable and safe.', 9500, 14000, 90, 120, 0, 95000, 270000, 785000, 'Diesel', 2400, 2016, 'Manual', 5, 4, 'Hilux.jpg', 'Hilux1.jpg', 'Hilux2.jpg', 'Hilux3.jpg', 'Hilux4.jpg', 1, 1, 1, 0, 1, 1, 0, 1, 0, 1, 0, 1, '2025-06-14 10:18:38', NULL),
(39, 'Vitz', 'Car', 23, 'The Toyota Vitz is the perfect compact car for city driving, offering excellent fuel efficiency, easy maneuverability, and surprising interior space. Its peppy engine, tight turning radius, and user-friendly features make it ideal for daily commutes, solo trips, or navigating busy streets with ease.', 7500, 11000, 70, 85, 0, 68500, 210000, 600000, 'Petrol', 1500, 2018, 'Automatic', 5, 4, 'Vitz.jpg', 'Vitz1.jpg', 'Vitz2.jpg', 'Vitz3.jpg', '', 1, 1, 1, 0, 1, 1, 0, 1, 0, 1, 0, 0, '2025-06-14 10:37:28', NULL),
(40, '530e M', 'Car', 33, 'The BMW 530e M Sport redefines executive driving with its plug-in hybrid powertrain, sporty elegance, and cutting-edge technology. Combining a 2.0L turbocharged engine with an electric motor, it delivers 292 HP and 420 Nm torque, accelerating from 0–62 mph in 6.1 seconds while offering an electric-only range of up to 63 miles (WLTP) for emission-free city commutes.', 0, 34000, 0, 260, 42000, 0, 0, 0, 'Petrol', 2000, 2017, 'Automatic', 5, 4, 'BMW 530E M.webp', 'BMW 530E M1.jpg', 'BMW 530E M2.jpg', 'BMW 530E M4.jpg', 'BMW 530E M5.jpg', 1, 1, 1, 1, 1, 1, 1, 1, 0, 1, 0, 1, '2025-06-14 10:54:25', NULL),
(41, 'Axela 3', 'Car', 30, 'The Mazda Axela (sold globally as the Mazda3) is a versatile compact car renowned for its sleek design, responsive handling, and advanced Skyactiv technology. Available as a 4-door sedan or 5-door hatchback, it combines fuel efficiency with a premium driving experience, making it ideal for city commutes, weekend getaways, or business travel.', 8000, 12000, 75, 100, 16500, 72000, 220000, 645000, 'Petrol', 2000, 2018, 'Automatic', 5, 4, 'Axela.jpg', 'Axela1.jpg', 'Axela2.jpg', 'Axela4.jpg', '', 1, 1, 1, 0, 1, 1, 1, 1, 0, 1, 0, 1, '2025-06-14 11:29:18', NULL),
(42, 'Yaris GR', 'Car', 23, 'Rent the Toyota Yaris GR – a rally-bred, high-performance hot hatch that delivers thrilling power, razor-sharp handling, and race-inspired engineering in a compact package. With its turbocharged 3-cylinder engine, GR-FOUR AWD system, and aggressive styling, this pocket rocket is built for drivers who crave exhilarating performance on both road and track.', 10000, 18000, 100, 145, 0, 94000, 286000, 845000, 'Hybrid', 1500, 2024, 'Automatic', 5, 4, 'Yaris-GR.jpg', 'Yaris-GR1.jpg', 'Yaris-GR2.jpg', 'Yaris-GR3.jpg', 'Yaris-GR4.jpg', 1, 1, 1, 1, 1, 1, 1, 1, 0, 1, 0, 1, '2025-06-14 11:37:07', NULL),
(43, 'Benz CLA200', 'Car', 26, 'The Mercedes-Benz CLA 200 blends coupe-inspired styling, advanced technology, and dynamic driving into a compact luxury package, making it ideal for urban exploration, business travel, or stylish getaways. With its turbocharged engine, premium interior, and cutting-edge infotainment, the CLA 200 delivers a refined yet exhilarating experience.', 28000, 35000, 240, 270, 45000, 255000, 820000, 0, 'Petrol', 2000, 2019, 'Automatic', 5, 4, 'benz 200.jpg', 'benz 2001.jpg', 'benz 200 2.jpg', 'benz 2003.jpg', 'benz 2004.jpg', 1, 1, 1, 1, 1, 1, 1, 1, 0, 1, 1, 1, '2025-06-14 11:47:10', '2025-06-14 12:35:54'),
(44, 'Prius', 'Car', 23, 'The Toyota Prius is the world’s most iconic hybrid, offering exceptional fuel economy, cutting-edge safety features, and a comfortable ride—perfect for city commutes, road trips, or eco-conscious travel. With its Hybrid Synergy Drive system, the Prius delivers up to 54 MPG (or 86 km electric-only range for plug-in models) while reducing emissions, making it a cost-effective and planet-friendly choice.', 7500, 12000, 70, 95, 15000, 66000, 210000, 612000, 'Hybrid', 1800, 2015, 'Automatic', 5, 4, 'Prius.jpg', 'Prius1.jpg', 'Prius2.jpg', 'Prius3.jpg', '', 1, 1, 1, 0, 1, 1, 1, 1, 0, 1, 0, 0, '2025-06-14 11:54:33', NULL),
(46, 'CHR', 'SUV', 23, 'Our stylish Toyota C-HR hybrid crossover combines bold design with exceptional fuel efficiency (up to 54 MPG), offering a comfortable ride with advanced safety features - the perfect compact SUV for city exploration or weekend getaways with its sporty handling and premium interior amenities.', 11000, 16000, 95, 140, 0, 95000, 322000, 952000, 'Hybrid', 2000, 2019, 'Automatic', 5, 4, 'c-hr1.jpg', 'c-hr2.jpg', 'c-hr3.jpg', 'c-hr4.jpg', 'c-hr5.jpg', 1, 1, 1, 1, 1, 1, 1, 1, 0, 1, 0, 1, '2025-07-05 01:50:06', NULL),
(47, 'Hiace', 'Van', 23, 'Our versatile Toyota HiAce van offers flexible 15-seat configurations with durable diesel engines and spacious cargo capacity - ideal for group tours, airport transfers, or business teams needing reliable transportation with Toyota\'s legendary dependability.', 10000, 14000, 90, 135, 0, 90000, 290000, 865000, 'Diesel', 2800, 2013, 'Manual', 13, 3, 'HIACE.jpg', 'HIACE1.jpg', 'HIACE2.jpg', 'HIACE3.jpg', 'HIACE4.png', 1, 1, 1, 0, 1, 0, 0, 0, 0, 1, 0, 0, '2025-07-05 01:54:16', NULL),
(48, 'CX-5', 'SUV', 30, 'Experience premium driving in our Mazda CX-5 SUV featuring luxurious interiors, a powerful 2.5L turbo engine, and i-Activ AWD system - perfect for families or professionals wanting a comfortable, tech-packed vehicle with excellent safety ratings for both city and highway travel.', 11000, 15000, 100, 150, 0, 99000, 318000, 898000, 'Petrol', 2500, 2016, 'Automatic', 5, 4, 'Mazda-CX-5.jpg', 'Mazda-CX-52.jpg', 'Mazda-CX-53.jpg', 'Mazda-CX-54.jpg', '', 1, 1, 1, NULL, 1, 1, 1, 1, NULL, 1, 1, 1, '2025-07-05 04:26:45', '2025-07-05 05:35:37'),
(49, 'Fuso Rosa', 'Bus', 24, 'The rugged Mitsubishi Fuso Rosa minibus provides reliable group transportation with 16-33 seat configurations, durable diesel engine options, and available 4WD - an excellent choice for school trips, corporate shuttles, or tourism operators needing dependable people-moving capacity.', 0, 17000, 0, 180, 0, 160000, 0, 0, 'Diesel', 4000, 2016, 'Manual', 28, 2, 'fuso.jpg', 'fuso2.jpg', 'fuso1.jpg', 'fuso3.jpg', '', 1, 1, 1, 0, 1, 1, 0, 0, 1, 1, 0, 0, '2025-07-05 04:29:14', NULL),
(50, 'Fuso Rosa', 'Bus', 24, 'The rugged Mitsubishi Fuso Rosa minibus provides reliable group transportation with 16-33 seat configurations, durable diesel engine options, and available 4WD - an excellent choice for school trips, corporate shuttles, or tourism operators needing dependable people-moving capacity.\r\n', 0, 16000, 0, 170, 0, 152000, 465000, 1300000, 'Diesel', 4000, 2015, 'Manual', 28, 2, 'WhatsApp-Image-2019-08-21-at-4.10.39-PM_covered.jpg', 'WhatsApp-Image-2019-08-21-at-4.10.38-PM_covered.jpg', 'WhatsApp-Image-2019-08-21-at-4.10.41-PM-_covered.jpg', 'WhatsApp-Image-2019-08-21-at-4.10.39-PM-1.jpeg', 'WhatsApp-Image-2019-08-21-at-4.10.40-PM.jpeg', 1, 1, 1, 0, 1, 1, 0, 0, 1, 1, 0, 0, '2025-07-05 04:31:15', NULL),
(51, 'Aqua', 'Car', 23, 'The efficient Toyota Aqua hybrid hatchback offers incredible fuel economy (3.3L/100km) in a surprisingly spacious package - ideal for urban driving, short trips, or eco-conscious renters wanting Toyota reliability with minimal fuel costs.', 7500, 11500, 70, 90, 15000, 65000, 200000, 580000, 'Hybrid', 1500, 2018, 'Automatic', 5, 4, 'Aqua.jpg', 'Aqua1.jpg', 'Aqua2.jpg', 'Aqua3.jpg', '', 1, 1, 1, 0, 1, 1, 1, 1, 0, 1, 0, 0, '2025-07-05 04:33:22', NULL),
(52, 'Leaf', 'Car', 27, 'The Nissan Leaf is a groundbreaking all-electric hatchback (now transitioning to an SUV in its 2026 model) that offers zero-emission driving, low operating costs, and user-friendly technology. As the world’s first mass-market EV, it’s perfect for eco-conscious renters, urban commuters, and businesses aiming to reduce their carbon footprint.', 8500, 12000, 70, 95, 0, 72000, 245000, 700000, 'Electric', 60, 2025, 'Automatic', 5, 4, '2025-nissan-leaf-121-6690462ff1899.jpg', '2025-nissan-leaf-white-34.jpg', 'interior-white-2.jpg', '2022_nissan_leaf_rearseat.jpg', '', 1, 1, 1, 1, 1, 1, 1, 1, 0, 1, 0, 0, '2025-07-05 05:06:24', NULL),
(53, 'Hiace', 'Van', 23, 'The High Roof HiAce provides extra headroom and cargo space while maintaining the standard model\'s reliability - perfect for taller cargo needs, wheelchair accessibility, or groups wanting more comfortable standing room during transfers.', 11000, 15000, 100, 140, 0, 95000, 315000, 900000, 'Diesel', 3000, 2017, 'Manual', 18, 3, 'kdh.jpg', 'kdh1.jpg', 'kdh2.jpg', 'kdh3.jpg', '', 1, 1, 1, 0, 1, 1, 0, 1, 1, 1, 0, 0, '2025-07-05 05:08:43', NULL),
(54, 'Civic SR', 'Car', 25, 'The Honda Civic SR is a mid-spec variant of Honda’s iconic compact car, blending sporty design, hybrid efficiency, and cutting-edge technology for an engaging yet practical driving experience. Perfect for city commutes, weekend getaways, or business travel, the Civic SR offers a balance of performance and comfort with Honda’s renowned reliability.', 10500, 14000, 95, 135, 20000, 94000, 300000, 880000, 'Petrol', 1500, 2022, 'Automatic', 5, 4, 'alt_18_honda_civic_coupe_si.jpg', 'hatchback-petrol-21f79fa8bd1a.jpg', 'ad.jpg', 'jk.jpg', '', 1, 1, 1, 1, 1, 1, 1, 1, 0, 1, 0, 1, '2025-07-05 05:11:10', NULL),
(55, 'Sealion 6', 'SUV', 28, 'The BYD Sealion 6 is a mid-size plug-in hybrid SUV that combines cutting-edge DM-i hybrid technology, premium comfort, and impressive electric range, making it a top choice for eco-conscious drivers and families seeking versatility.', 9000, 13000, 75, 95, 0, 78000, 258000, 762000, 'Electric', 150, 2024, 'Automatic', 5, 4, '01-l.jpg', '2024-byd-sealion-6-drive-day-084.jpg', 'byd-sealion-6-11.jpg', '2025_byd_sealion_6_dm-i_-13.jpg', 'images.jpeg', 1, 1, 1, 1, 1, 1, 1, 1, 0, 1, 1, 1, '2025-07-05 05:12:59', NULL),
(56, 'Atto 3', 'SUV', 28, 'Rent the futuristic BYD Atto 3 electric SUV featuring a 420km range, rapid charging (30-80% in 29 mins), and a rotating 15.6\" touchscreen - perfect for eco-conscious travelers seeking premium tech and zero-emission driving in urban environments. With 5-star safety ratings and spacious interiors, it\'s ideal for both business and leisure rentals.', 8500, 12000, 70, 95, 0, 72000, 245000, 700000, 'Electric', 150, 2024, 'Automatic', 5, 4, 'BYD-Atto.jpg', 'BYD-Atto1.jpg', 'BYD-Atto2.jpg', 'BYD-Atto3.jpg', '', 1, 1, 1, 1, 1, 1, 1, 1, 0, 1, 0, 1, '2025-07-05 05:14:32', NULL),
(57, 'RAV4', 'SUV', 23, 'Rent our popular Toyota RAV4 hybrid SUV combining excellent fuel efficiency (up to 40 MPG) with ample cargo space and advanced safety tech - a great all-rounder for families, road trips, or business travelers needing a comfortable, eco-friendly vehicle.', 9000, 12000, 75, 100, 0, 80000, 0, 0, 'Hybrid', 2000, 2020, 'Automatic', 5, 4, 'RAV4.jpg', 'RAV41.jpg', 'RAV42.jpg', 'RAV43.jpg', 'RAV44.jpg', 1, 1, 1, 0, 1, 1, 1, 1, 0, 1, 0, 1, '2025-07-05 05:16:12', NULL),
(58, 'Alto K10', 'Car', 31, 'Our budget-friendly Suzuki Alto delivers outstanding fuel efficiency (up to 33 km/L) in a compact package with easy maneuverability - the perfect economical choice for city commuting, solo travelers, or first-time drivers wanting an affordable rental option.', 5000, 8000, 50, 70, 0, 48000, 135000, 380000, 'Petrol', 1000, 2016, 'Automatic', 4, 4, 'K10.jpeg', 'K101.jpeg', 'K102.jpeg', 'K103.jpg', '', 1, 0, 1, 0, 1, 0, 0, 1, 0, 1, 0, 0, '2025-07-05 05:26:08', NULL),
(59, 'NV350', 'Van', 27, 'The Nissan NV350 Urvan is a reliable and spacious commercial van designed for group travel, business transport, and cargo hauling. With its fuel-efficient diesel engine, flexible seating configurations (up to 18 passengers), and rugged durability, it’s ideal for corporate shuttles, airport transfers, and large family trips.', 9000, 13000, 85, 125, 0, 80000, 260000, 750000, 'Diesel', 2500, 2014, 'Manual', 14, 3, 'NISSAN NV350.jpg', 'NISSAN NV3501.jpg', 'NISSAN NV3502.jpg', 'NISSAN NV3503.jpg', '', 1, 1, 1, 0, 1, 1, 0, 0, 0, 1, 0, 0, '2025-07-05 05:27:54', NULL),
(60, 'ZS', 'SUV', 34, 'The MG ZS is a compact SUV that combines modern design, advanced technology, and impressive fuel efficiency, making it ideal for city driving, family trips, or weekend getaways. With its spacious interior, hybrid/electric options, and premium features, the ZS delivers comfort and versatility at an affordable price.', 8000, 12000, 70, 90, 0, 65000, 220000, 620000, 'Electric', 150, 2024, 'Automatic', 5, 4, 'mg.jpg', 'mg2.jpg', 'mg3.jpeg', 'mg4.jpg', '', 1, 1, 1, 1, 1, 1, 1, 1, 0, 1, 0, 1, '2025-07-05 05:29:59', NULL),
(61, 'Wagon R Fz', 'Car', 31, 'The Suzuki Wagon R FZ is a kei-class mini car renowned for its exceptional fuel efficiency, compact size, and surprisingly spacious interior. Designed for urban mobility, this tall-boy hatchback maximizes cabin space while remaining easy to maneuver in tight city streets. With its lightweight design, hybrid options, and low running costs, the Wagon R FZ is ideal for daily commutes, small families, or budget-conscious travelers.', 6000, 8500, 60, 75, 0, 50000, 165000, 450000, 'Petrol', 660, 2019, 'Automatic', 4, 4, 'R_FZ.jpeg', 'R_FZ1.jpeg', 'R_FZ2.jpeg', 'R_FZ3.jpg', '', 1, 1, 1, 0, 1, 1, 0, 1, 0, 1, 0, 0, '2025-07-05 05:32:07', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `booking`
--
ALTER TABLE `booking`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `brands`
--
ALTER TABLE `brands`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contact`
--
ALTER TABLE `contact`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `drivers`
--
ALTER TABLE `drivers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `vehicles`
--
ALTER TABLE `vehicles`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `booking`
--
ALTER TABLE `booking`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=217;

--
-- AUTO_INCREMENT for table `brands`
--
ALTER TABLE `brands`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT for table `contact`
--
ALTER TABLE `contact`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `drivers`
--
ALTER TABLE `drivers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `vehicles`
--
ALTER TABLE `vehicles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=62;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
