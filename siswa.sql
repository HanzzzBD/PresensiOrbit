-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Server version:               9.1.0 - MySQL Community Server - GPL
-- Server OS:                    Win64
-- HeidiSQL Version:             12.8.0.6908
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

-- Dumping data for table presensi_orbit.siswa: ~34 rows (approximately)
REPLACE INTO `siswa` (`email`, `nama_lengkap`, `kelas`, `divisi`, `no_hp`, `gender`, `password`, `remember_token`, `avatar`) VALUES
	('abielgibran@gmail.com', 'Abiel Gibran', 'XI TAV 2', 'RPL', NULL, 'L', '$2y$12$D/BmNrPuezX1SsSFnrDmiOAkl1/Z7QqRppl0NuwIlI0PdE7fjh8CO', '', NULL),
	('abiyyahamdan@gmail.com', 'Abiyya Hamdan', 'XI RPL 3', 'RPL', NULL, 'L', '$2y$12$j/HrEh3ekb2cUVLG.KvqbOsRGJzFDMzXCAxf5luLsoyQq9oXbkpZG', '', NULL),
	('ahmadfaridl@gmail.com', 'Ahmad Faridl Fathurohman', 'X PPLG 1', 'RPL', NULL, 'L', '$2y$12$EBDgZIZ3WYJ.ctfYOoJyLOBVz2kjH3u4bON58kUAPGOQkT2W1VuX2', '', NULL),
	('alfathzidane@gmail.com', 'Muhammad Alfath Zidane', 'X PPLG 1', 'RPL', NULL, 'L', '$2y$12$Nb/pLDpLUIXNs6JivrTH5ewX8Kem6voqmm2b5b5VLBOsYSCnSYENC', '', NULL),
	('andikarasya@gmail.com', 'Andika Rasya Putra', 'XI RPL 2', 'RPL', NULL, 'L', '$2y$12$B5ux0ZGMiKR0pkWRNvkeXuBOK5wEJzYHktGgQHzf/5eMaZLHY1VlS', '', NULL),
	('andikari@gmail.com', 'Andikari', 'X PPLG 1', 'RPL', NULL, 'L', '$2y$12$RHLW7zxVldA0mzSKi7rRxOA24tqlM5teaUiGBPu19S51Qc82Ygkdy', '', NULL),
	('asepsulaeman@gmail.com', 'Asep Sulaeman', 'XI RPL 2', 'RPL', NULL, 'L', '$2y$12$FjJgiyyK3z0qrQbM4ot8xukbptMYTCbqX1ltxo5A2PvCYB5E.WsbG', '', NULL),
	('deckyheryadi@gmail.com', 'Decky Heryadi', 'X PPLG 2', 'RPL', NULL, 'L', '$2y$12$nEmOXB8Yzkeei0yOGrsJt.545u2bsk/babn6AXAGAQYWW5iDvnIA2', '', NULL),
	('fajarhahdi@gmail.com', 'MUCHAMMAD FAJAR HAHDI ZUHDA', 'X PPLG 1', 'RPL', NULL, 'L', '$2y$12$Jh.jYPpD8IUxycrdiGV.R.1A0hJHUAUmt2OKR7sGc8aPKqvWRpVdi', '', NULL),
	('farhansyah@gmail.com', 'Farhansyah', 'XI RPL 1', 'RPL', NULL, 'L', '$2y$12$SSRRy9GYPEjwulBYHPbJNeiXASRHICiypzAB39AejRJNwhUd2WJ6C', '', NULL),
	('fathanfarraz@gmail.com', 'Fathan Farraz Ghairan', 'X PPLG 1', 'RPL', NULL, 'L', '$2y$12$cdRrKJT.DFr5LxffKY7sGOPpFk./eRl.eno9tkyN9lYgeYnXuNaCu', '', NULL),
	('fiqriramadhan@gmail.com', 'Muhammad Fiqri Ramadhan Kurniawan', 'XI RPL 2', 'RPL', NULL, 'L', '$2y$12$T9J5HFdmItOVSPDcXTwJ1OFZp7Qhx3GCx2Ynoo.LgzxtO02Ot9w/S', '', NULL),
	('hadrianrangga@gmail.com', 'Hadrian Rangga Ardiantara', 'XI RPL 2', 'RPL', '089637037236', 'L', '$2y$12$yE5duDQWyOw4CR46/fLlaO9mXsu8MfnuLvQq/fTzMghrSTWu6Vv.e', '', 'avatars/Fz4ilJ7yS5J2c4y6D6abmbFLh8CH3ciQfz2sdYeb.jpg'),
	('hasbywira@gmail.com', 'Hasby Wira Al Muflih', 'XI RPL 2', 'RPL', NULL, 'L', '$2y$12$hrLUtepWWV9NKEscg4HgOOVLOxRSYkeAvg9Nsw3Ke182xJswGhtFq', '', NULL),
	('ikramsubagja@gmail.com', 'Muhammad Ikram Subagja Nurazzam', 'X PPLG 1', 'RPL', NULL, 'L', '$2y$12$U/bxL/qOf8nDvwX1yhnd/..yvsJ6tHyAPbhLliwonxA3no73LFW7W', '', NULL),
	('izzammuta@gmail.com', 'Izzam Mu\'ta Zia', 'X PPLG 3', 'RPL', NULL, 'L', '$2y$12$VXHAtyyLj2o4tMtRwmwqPu0E1UYuBgjf2g9ZjxQ1rFUCEoAhLCQYm', '', NULL),
	('juansara@gmail.com', 'Juan Sara Lawolo', 'X PPLG 1', 'RPL', NULL, 'L', '$2y$12$3sL6OM4K5E9nUeJ9F0DaFOnh1bBbRb2iIag4wSa35MvfmVdZZeypS', '', NULL),
	('khairanaura@gmail.com', 'Khaira Naura Khalishah', 'XI RPL 2', 'RPL', NULL, 'L', '$2y$12$wSVBGfdQ5aIkil7iWUXqFutpJ42Q5SSC.wHXJUxAOsctGZPykJTz6', '', NULL),
	('khalifah@gmail.com', 'Muhammad Khalifa Aisy Hafiy', 'XI RPL 2', 'RPL', '085846754970', 'L', '$2y$12$EXMoQzgMqlFN4RVqMngnxeaVDql13jz0xkOkPn7SdI.cCjqEU11JO', '', NULL),
	('lathiefakmal@gmail.com', 'Muhammad Lathief Akmal El Azzam', 'X PPLG 1', 'RPL', NULL, 'L', '$2y$12$ePXXZww6TrG3hWLsGaCevuoqz4LoSh1nKJFLn6mzuCOhNaSHXX2s2', '', NULL),
	('nafilalghaly@gmail.com', 'Nafil Alghaly', 'XI TAV 2', 'RPL', '087723680793', 'L', '$2y$12$WRX50XIVYu/rI34PN2kEJuRXTDcdHA/0HC0rFZH8GhcG1jPPC8URm', 'Af1MpxaRYbN53XYmc0qbNVahwNIiIFUWxww2Gcuw00AI92SBn5dK7wGzZrCU', 'avatars/SPjqRuennHV52GJYY7VyPtmE2OBOt7OFeQ2nvZpl.jpg'),
	('najibarsyaq@gmail.com', 'Najiib Arsyaq Rabbani', 'X PPLG 3', 'RPL', NULL, 'L', '$2y$12$eRG8ftufftqEo0G4veoxmeCcah7br2DKnvcDmkF40LFBFOELTyaIO', '', NULL),
	('naufalrizqi@gmail.com', 'Naufal Rizqi Ramdhany', 'X PPLG 1', 'RPL', NULL, 'L', '$2y$12$vgrx64MqS2YefYX4d237WOMrrQJxZpa5Sc4n4pKHaU6FGWwYF2e5K', '', NULL),
	('nayyaraaina@gmail.com', 'Nayyara Aina Nida Ramdhani', 'X PPLG 1', 'RPL', NULL, 'P', '$2y$12$6ZWITWqWPe2oDp3Xvg/Vc.T0HHHSXOZ3ojeaRjQoi5YqTL78cuX/W', '', NULL),
	('nouvalrasya@gmail.com', 'Nouval Rashya Ashari', 'XI RPL 2', 'RPL', NULL, 'L', '$2y$12$l0Hu9jbRInTfW/82NbxLjebOTS9CrVLaqEmIckoTY/.SRdXjmYxOG', '', NULL),
	('rafiedirgahayu@gmail.com', 'Muhammad Nur Rafie Dirgahayu', 'XI RPL 2', 'RPL', NULL, 'L', '$2y$12$ohkHdIflhXoCEWc2WAMPMuuqna82WcGqPgaJhs9fNQoAJ1nIVSKca', '', NULL),
	('rayshadziwidian@gmail.com', 'Raysha Dziwidian Destha', 'X PPLG 3', 'RPL', NULL, 'L', '$2y$12$G62kXy.UT3fEixrhy01KXurkrHgZthCYWxzeCp7IJspNOOWH.Irze', '', NULL),
	('rezvanullohalmushlih@gmail.com', 'Rezvanulloh Al-Mushlih', 'X PPLG 3', 'RPL', NULL, 'L', '$2y$12$/yJZIE1uNuxxp1zkdFQbCuOVLm68Pwn6VW62Asx0Crst2jMCgY2fq', '', NULL),
	('rigapratama@gmail.com', 'Riga Hikmat Pratama', 'X PPLG 1', 'RPL', NULL, 'L', '$2y$12$wvYYaQheg0JQ/mKJGpOOu.eQrLDKaE3OR/rxymrVwLNiDrG.8SKEe', '', NULL),
	('sabillatsurayya@gmail.com', 'Sabilla Tsurayya Muchlis', 'X PPLG 1', 'RPL', NULL, 'P', '$2y$12$5JsljQ.7ID5Mp0QpWETXTeeSBM8TU4P2YbFNA.saYduBmspj1YiuK', '', NULL),
	('segianmochamad@gmail.com', 'Sergian Mochamad', 'X PPLG 3', 'RPL', NULL, 'L', '$2y$12$7VG9tZAK738sOK8ykQ1e5uThTqnVSbVfh2GyuZ4mUwVeNpnUZUZYy', '', NULL),
	('valdisalfarshad@gmail.com', 'Muhamad Valdis Alfarshad', 'X PPLG 1', 'RPL', NULL, 'L', '$2y$12$K8iZlIQfBj9BTzt0BghnMOBKhcGNAnA1n1qUV1mex/yq6U1kF9Rjq', '', NULL),
	('zakicairo@gmail.com', 'Zaki Cairo Azwar', 'XI RPL 2', 'RPL', NULL, 'L', '$2y$12$rUJ27UUjEPFTXpXDwdo/veBNkiIbtcDgfv2.IEwvTZLk7roqzDY8m', '', NULL),
	('zanetaaulia@gmail.com', 'Zaneta Aulia Putri', 'XI RPL 2', 'RPL', NULL, 'L', '$2y$12$bFOA6O5wjXvoNg7fdWEn/.GKjCjr2tq3ojPsl0XM.lBHu4.DhPW8q', '', NULL);

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
