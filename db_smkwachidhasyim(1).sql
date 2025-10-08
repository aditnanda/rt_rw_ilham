-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 08 Okt 2025 pada 08.11
-- Versi server: 8.0.40
-- Versi PHP: 8.2.26

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `db_smkwachidhasyim`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_absensi`
--

CREATE TABLE `tbl_absensi` (
  `id_absensi` int NOT NULL,
  `siswa_nis` varchar(30) NOT NULL,
  `absensi` varchar(16) NOT NULL,
  `tanggal` datetime NOT NULL,
  `menit` varchar(20) NOT NULL,
  `pelajaran` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `tbl_absensi`
--

INSERT INTO `tbl_absensi` (`id_absensi`, `siswa_nis`, `absensi`, `tanggal`, `menit`, `pelajaran`) VALUES
(81, 'abc', 'abc', '2022-07-04 04:59:06', '', ''),
(83, '123', 'Hadir', '2022-07-05 06:07:44', '', ''),
(93, 'a', 'a', '2022-07-05 13:46:34', 'a', 'Matematika'),
(94, 'a', 'Novi', '2022-07-05 13:47:11', '30 menit', 'Matematika'),
(96, 'NIS00122', 'Hadir', '2022-07-05 13:51:01', '30 menit', 'Matematika'),
(97, 'NIS00123', 'Hadir', '2022-07-05 13:51:49', '90 menit', 'Bahasa Indonesia');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_agenda`
--

CREATE TABLE `tbl_agenda` (
  `agenda_id` int NOT NULL,
  `agenda_nama` varchar(200) DEFAULT NULL,
  `agenda_tanggal` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `agenda_deskripsi` text,
  `agenda_mulai` date DEFAULT NULL,
  `agenda_selesai` date DEFAULT NULL,
  `agenda_tempat` varchar(90) DEFAULT NULL,
  `agenda_waktu` varchar(30) DEFAULT NULL,
  `agenda_keterangan` varchar(200) DEFAULT NULL,
  `agenda_author` varchar(60) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `tbl_agenda`
--

INSERT INTO `tbl_agenda` (`agenda_id`, `agenda_nama`, `agenda_tanggal`, `agenda_deskripsi`, `agenda_mulai`, `agenda_selesai`, `agenda_tempat`, `agenda_waktu`, `agenda_keterangan`, `agenda_author`) VALUES
(5, 'Penyembelihan Hewan Kurban Idul Fitri 2022', '2021-12-14 15:03:55', 'Idul Adha yang biasa disebut lebaran haji atapun lebaran kurban sangat identik dengan penyembelihan hewan kurban. RT RW (Kabupaten) Suarabaya, tahun ini juga melakukan penyembelihan hewan kurban. Yang rencananya akan dihadiri oleh guru-guru, siswa dan pengurus OSIS.', '2021-07-19', '2021-07-19', ' RT RW (Kabupaten) Surabaya', ' 08.00 - 11.00 WIB', 'Dihadiri oleh guru-guru, siswa dan pengurus OSIS dan karyawan\r\n', 'M Ilham H'),
(6, 'Peringatan Bulan Puasa 1 Syawal  1443', '2022-03-25 12:26:36', 'Peringatan Bulan Puasa 1 Syawal  1443', '2022-03-21', '2022-03-01', 'RT RW (Kabupaten)', '07.00-15.00', 'Dihadiri oleh guru dan staf RT RW (Kabupaten)', 'M Ilham H'),
(7, 'Pengumuman Ujian NU Maarif', '2022-03-25 12:28:19', 'Pengumuman Ujian NU Maarif', '2022-02-21', '2022-03-25', 'Aula RT RW (Kabupaten) Surabaya', '07.00-15.00', 'DIhadiri oleh guru-guru RT RW (Kabupaten)', 'M Ilham H'),
(8, 'Pengumuman Ujian UNBK', '2022-03-25 12:29:15', 'Pengumuman Ujian UNBK', '2022-03-21', '2022-03-25', 'Aula RT RW (Kabupaten) Surabaya', '07.00-15.00', 'Dihadiri oleh guru dan staf RT RW (Kabupaten) Surabaya', 'M Ilham H'),
(9, 'Idul qurban', '2022-07-04 03:30:46', 'Idul qurban', '2022-07-10', '2022-07-10', 'RT RW (Kabupaten)', '08.00-15.00 WIB', 'DI RT RW (Kabupaten)', 'M Ilham H');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_album`
--

CREATE TABLE `tbl_album` (
  `album_id` int NOT NULL,
  `album_nama` varchar(50) DEFAULT NULL,
  `album_tanggal` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `album_pengguna_id` int DEFAULT NULL,
  `album_author` varchar(60) DEFAULT NULL,
  `album_count` int DEFAULT '0',
  `album_cover` varchar(40) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `tbl_album`
--

INSERT INTO `tbl_album` (`album_id`, `album_nama`, `album_tanggal`, `album_pengguna_id`, `album_author`, `album_count`, `album_cover`) VALUES
(8, 'Tampak depan', '2022-03-25 12:35:08', 1, 'M Ilham H', 1, '2427fa1ad1f67941e21069c2333a2518.jpeg'),
(9, 'Gerbang Pintu Masuk', '2022-03-25 12:36:01', 1, 'M Ilham H', 1, 'c717076ad99af583686d6f172b26c0be.jpeg'),
(10, 'Ruangan Ujian untuk siswa', '2022-03-25 12:36:14', 1, 'M Ilham H', 2, '759ef37d11c8b1bfd0f8e3bbe2365e8e.jpeg'),
(11, 'Halaman depan', '2022-03-25 12:36:29', 1, 'M Ilham H', 3, '7daf8e963bdb0637822f6135d2e358c2.jpeg'),
(12, 'Lapangan RT RW (Kabupaten) ', '2022-03-25 12:36:43', 1, 'M Ilham H', 0, '67b1643f5a3ffb0c74629fe390c08098.jpeg'),
(13, 'Ruangan Lab', '2022-03-25 12:37:10', 1, 'M Ilham H', 2, '4eb62293ae4d96ed79366df371764c64.jpeg');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_files`
--

CREATE TABLE `tbl_files` (
  `file_id` int NOT NULL,
  `file_judul` varchar(120) DEFAULT NULL,
  `file_deskripsi` text,
  `file_tanggal` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `file_oleh` varchar(60) DEFAULT NULL,
  `file_download` int DEFAULT '0',
  `file_data` varchar(120) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_galeri`
--

CREATE TABLE `tbl_galeri` (
  `galeri_id` int NOT NULL,
  `galeri_judul` varchar(60) DEFAULT NULL,
  `galeri_tanggal` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `galeri_gambar` varchar(40) DEFAULT NULL,
  `galeri_album_id` int DEFAULT NULL,
  `galeri_pengguna_id` int DEFAULT NULL,
  `galeri_author` varchar(60) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `tbl_galeri`
--

INSERT INTO `tbl_galeri` (`galeri_id`, `galeri_judul`, `galeri_tanggal`, `galeri_gambar`, `galeri_album_id`, `galeri_pengguna_id`, `galeri_author`) VALUES
(31, 'Tampak depan', '2022-03-25 12:35:25', '8225c7d0e1e619b72029070b211a0e13.jpeg', 8, 1, 'M Ilham H'),
(32, 'Halaman depan', '2022-03-25 12:37:50', '1cc66850a69f0df3cf16052965f30610.jpeg', 11, 1, 'M Ilham H'),
(33, 'Halaman taman', '2022-03-25 12:38:05', '7d4524804c6feb8c609f3d1f3fedbc8e.jpeg', 11, 1, 'M Ilham H'),
(34, 'Gerbang Pintu Masuk', '2022-03-25 12:38:31', 'b5f852795ff25a141de893009559d5b9.jpeg', 9, 1, 'M Ilham H'),
(35, 'Halaman depan', '2022-03-25 12:38:48', 'aed4f0f1956421451854188741d3bb38.jpeg', 11, 1, 'M Ilham H'),
(36, 'Halaman depan', '2022-03-25 12:39:03', 'cdf8931b06689a7c25e358d33dadfa6b.jpeg', 10, 1, 'M Ilham H'),
(37, 'Ruangan lab komputer', '2022-03-25 12:39:20', 'b4116f0bc18e3a0f9ae85078ff6d50b6.jpeg', 10, 1, 'M Ilham H'),
(38, 'Ruangan kelas', '2022-03-25 12:39:43', 'de85e05c08071e29164454d7e1d883c7.jpeg', 13, 1, 'M Ilham H'),
(39, 'Ruangan lab komputer', '2022-03-25 12:39:56', '9bd85e075615a6a60f6f824a8cb39833.jpeg', 13, 1, 'M Ilham H');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_guru`
--

CREATE TABLE `tbl_guru` (
  `guru_id` int NOT NULL,
  `guru_nip` varchar(30) DEFAULT NULL,
  `guru_nama` varchar(70) DEFAULT NULL,
  `guru_jenkel` varchar(2) DEFAULT NULL,
  `guru_tmp_lahir` varchar(80) DEFAULT NULL,
  `guru_tgl_lahir` varchar(80) DEFAULT NULL,
  `guru_mapel` varchar(120) DEFAULT NULL,
  `guru_photo` varchar(40) DEFAULT NULL,
  `guru_tgl_input` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `tbl_guru`
--

INSERT INTO `tbl_guru` (`guru_id`, `guru_nip`, `guru_nama`, `guru_jenkel`, `guru_tmp_lahir`, `guru_tgl_lahir`, `guru_mapel`, `guru_photo`, `guru_tgl_input`) VALUES
(1, '444530', 'M izam', 'L', 'Aceh', '25 September 1998', 'Teknik Komputer', '4e6809d8f6f349846635c52ff7a2e509.png', '2017-01-26 07:49:43'),
(2, '444531', 'Indah petiwi', 'P', 'Probolinggo', '25 September 1997', 'Akuntansi', '3952a165cb1f9a950bea5e402abb46b5.png', '2017-01-26 13:38:54'),
(3, '444532', 'Anisa Fitri', 'L', 'Jakarta', '28 Agustus 199', 'Adm. Perkantoran', '5524d44fcdfa0ff02fb17284af4d56ef.png', '2017-01-26 13:41:20'),
(4, '444533', 'Ima Ulfa', 'P', 'Jakarta', '04 Januari 2000', 'Akuntansi', '5b21fffad534b4053da56e423d611979.png', '2017-01-26 13:42:08'),
(9, '444534', 'Andhika', 'L', 'Gresik', '25 September 1996', 'Desain grafis', 'c48c1ca976e7007c54afc7a915d8c274.png', '2021-12-07 15:05:37'),
(10, '444535', 'Miya', 'P', 'Sidoarjo', '25 Oktober 1999', 'Akuntansi', '64c9c9af114105cae8f633c8b1cb823a.png', '2021-12-07 15:26:30'),
(11, '444536', 'Maryam', 'P', 'Menganti', '27 November 1999', 'Adm. Perkantoran', '57f65cd03962fc363acd66f7bb218948.png', '2021-12-07 15:27:50'),
(12, '444537', 'Udin', 'L', 'Surabaya', '22 Agustus 1999', 'Ilmu Komputer', '2399092803d4aa09f8e533d0c1c22e20.png', '2021-12-07 15:28:58'),
(13, '444538', 'Rahayu', 'P', 'Sidoarjo', '3 Juli 1985', 'Akuntansi', 'e11a89c469bd4b2b68c68d3827c989f7.png', '2021-12-07 15:30:59'),
(14, '444539', 'Ajeng', 'P', 'Bandung', '2 Mei 1989', 'Adm. Perkantoran', 'f19a2277b58b8cb14d8539efc53b3c5a.png', '2021-12-07 15:33:10'),
(15, '23433', 'Pak Junaidi', 'L', 'Surabaya', '20-01-1999', 'MTK', '016d71d72a67b96620d2b0fd59e3a268.jpg', '2022-07-04 03:27:02');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_inbox`
--

CREATE TABLE `tbl_inbox` (
  `inbox_id` int NOT NULL,
  `inbox_nama` varchar(40) DEFAULT NULL,
  `inbox_email` varchar(60) DEFAULT NULL,
  `inbox_kontak` varchar(20) DEFAULT NULL,
  `inbox_pesan` text,
  `inbox_tanggal` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `inbox_status` int DEFAULT '1' COMMENT '1=Belum dilihat, 0=Telah dilihat'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `tbl_inbox`
--

INSERT INTO `tbl_inbox` (`inbox_id`, `inbox_nama`, `inbox_email`, `inbox_kontak`, `inbox_pesan`, `inbox_tanggal`, `inbox_status`) VALUES
(5, 'milham', 'muh.ilhamh17@gmail.com', '087846101513', 'admin login\r\n', '2022-03-18 04:10:06', 0),
(6, 'Muhammad Ilham Hidayatullah', 'muh.ilhamh17@gmail.com', '087846101513', 'Pada hari rabu tgl 18/05/2022,,siswa kelas X AK masuk jam 07.00-15.00', '2022-05-18 05:57:43', 0),
(7, 'Muhammad Ilham Hidayatullah', 'muh.ilham17@gmail.com', '087846101513', 'Programnya sudah diedit', '2022-07-04 03:24:58', 0),
(8, 'Muhammad Badrus Sholeh Sholeh', 'badrus@alfalahsby.sch.id', '082291149946', 'aaaaa', '2025-10-08 07:34:20', 0);

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_kategori`
--

CREATE TABLE `tbl_kategori` (
  `kategori_id` int NOT NULL,
  `kategori_nama` varchar(30) DEFAULT NULL,
  `kategori_tanggal` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `tbl_kategori`
--

INSERT INTO `tbl_kategori` (`kategori_id`, `kategori_nama`, `kategori_tanggal`) VALUES
(1, 'Pendidikan', '2016-09-06 05:49:04'),
(2, 'Politik', '2016-09-06 05:50:01'),
(3, 'Sains', '2016-09-06 05:59:39'),
(5, 'Penelitian', '2016-09-06 06:19:26'),
(6, 'Prestasi', '2016-09-07 02:51:09'),
(13, 'Olah Raga', '2017-01-13 13:20:31');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_kelas`
--

CREATE TABLE `tbl_kelas` (
  `kelas_id` int NOT NULL,
  `kelas_nama` varchar(40) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `tbl_kelas`
--

INSERT INTO `tbl_kelas` (`kelas_id`, `kelas_nama`) VALUES
(22, 'X Akuntansi'),
(23, 'X Adm. Perkantoran'),
(24, 'X Multimedia'),
(25, 'XI Akuntansi'),
(26, 'XI Adm. Perkantoran'),
(27, 'XI Multimedia'),
(28, 'XII Akuntansi'),
(30, 'XII Adm. Perkantoran'),
(31, 'XII Multimedia'),
(32, 'X  Multimedia');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_komentar`
--

CREATE TABLE `tbl_komentar` (
  `komentar_id` int NOT NULL,
  `komentar_nama` varchar(30) DEFAULT NULL,
  `komentar_email` varchar(50) DEFAULT NULL,
  `komentar_isi` varchar(120) DEFAULT NULL,
  `komentar_tanggal` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `komentar_status` varchar(2) DEFAULT NULL,
  `komentar_tulisan_id` int DEFAULT NULL,
  `komentar_parent` int DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `tbl_komentar`
--

INSERT INTO `tbl_komentar` (`komentar_id`, `komentar_nama`, `komentar_email`, `komentar_isi`, `komentar_tanggal`, `komentar_status`, `komentar_tulisan_id`, `komentar_parent`) VALUES
(1, 'M Fikri', 'fikrifiver97@gmail.com', ' Nice Post.', '2018-08-07 15:09:07', '1', 24, 0),
(2, 'M Fikri Setiadi', 'fikrifiver97@gmail.com', ' Awesome Post', '2018-08-07 15:14:26', '1', 24, 0),
(3, 'Joko', 'joko@gmail.com', 'Thank you.', '2018-08-08 03:54:56', '1', 24, 1);

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_log_aktivitas`
--

CREATE TABLE `tbl_log_aktivitas` (
  `log_id` int NOT NULL,
  `log_nama` text,
  `log_tanggal` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `log_ip` varchar(20) DEFAULT NULL,
  `log_pengguna_id` int DEFAULT NULL,
  `log_icon` blob,
  `log_jenis_icon` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_nilai`
--

CREATE TABLE `tbl_nilai` (
  `nilai_id` int NOT NULL,
  `nilai_siswa_id` int DEFAULT NULL,
  `nilai_nis` varchar(255) DEFAULT NULL,
  `nilai_nama_siswa` varchar(255) DEFAULT NULL,
  `nilai_kelas` varchar(255) DEFAULT NULL,
  `nilai_tp` varchar(255) DEFAULT NULL,
  `nilai_mata_pelajaran` varchar(255) DEFAULT NULL,
  `nilai_tugas` varchar(255) DEFAULT NULL,
  `nilai_uts` varchar(255) DEFAULT NULL,
  `nilai_uas` varchar(255) DEFAULT NULL,
  `nilai_rata_rata` varchar(255) DEFAULT NULL,
  `nilai_keterangan` varchar(255) DEFAULT NULL,
  `nilai_guru_id` int DEFAULT NULL,
  `nilai_nama_guru` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

--
-- Dumping data untuk tabel `tbl_nilai`
--

INSERT INTO `tbl_nilai` (`nilai_id`, `nilai_siswa_id`, `nilai_nis`, `nilai_nama_siswa`, `nilai_kelas`, `nilai_tp`, `nilai_mata_pelajaran`, `nilai_tugas`, `nilai_uts`, `nilai_uas`, `nilai_rata_rata`, `nilai_keterangan`, `nilai_guru_id`, `nilai_nama_guru`) VALUES
(17, 34, 'NIS00122', 'Ali\r\n			', 'X Akuntansi', '2021-2022', 'Akuntansi', '80', '89', '90', NULL, 'Lulus', NULL, NULL),
(18, 35, 'NIS00123', 'Nurul', 'XI Adm. Perkantoran', '2021-2022', 'Administrasi Perkantoran', '86', '90', '90', NULL, 'Lulus', NULL, NULL),
(19, 36, 'NIS00124', 'Novi\r\n			', 'XII Multimedia', '2021-2022', 'Multimedia', '86', '90', '89', NULL, 'Lulus', NULL, NULL),
(20, 37, 'NIS00125', 'Hani\r\n			', 'X Akuntansi', '2021-2022', 'Akuntansi', '90', '85', '89', NULL, 'Lulus', NULL, NULL),
(21, 38, 'NIS00126', 'Raka\r\n			', 'XI Adm. Perkantoran', '2021-2022', 'Administrasi Perkantoran', '90', '90', '89', NULL, 'Lulus', NULL, NULL),
(22, 39, 'NIS00127', 'Riko\r\n			', 'XII Multimedia', '2021-2022', 'Multimedia', '89', '87', '89', NULL, 'Lulus', NULL, NULL),
(23, 41, 'NIS00128', 'Farid\r\n			', 'X Akuntansi', '2021-2022', 'Akuntansi', '86', '90', '89', NULL, 'Lulus', NULL, NULL),
(24, 42, 'NIS00129', 'Dani\r\n			', 'XI Adm. Perkantoran', '2021-2022', 'Administrasi Perkantoran', '89', '85', '89', NULL, 'Lulus', NULL, NULL),
(25, 43, 'NIS00130', 'Doni\r\n			', 'XII Multimedia', '2021-2022', 'Multimedia', '86', '90', '89', NULL, 'Lulus', NULL, NULL),
(26, 44, 'NIS00131', 'Rafi\r\n			', 'XI Multimedia', '2021-2022', 'Multimedia', '90', '90', '89', NULL, 'Lulus', NULL, NULL),
(27, 45, 'NIS00132', 'Adi\r\n			', 'X Akuntansi', '2021-2022', 'Akuntansi', '86', '90', '89', NULL, 'Lulus', NULL, NULL),
(28, 46, 'NIS00133', 'Edi\r\n			', 'XI Adm. Perkantoran', '2021-2022', 'Administrasi Perkantoran', '40', '35', '30', NULL, 'Tidak Lulus', NULL, NULL),
(29, 47, 'NIS00134', 'Udin\r\n			', 'XII Multimedia', '2021-2022', 'Multimedia', '86', '90', '89', NULL, 'Lulus', NULL, NULL),
(30, 48, 'NIS00135', 'Lala\r\n			', 'X Akuntansi', '2021-2022', 'Akuntansi', '86', '90', '89', NULL, 'Lulus', NULL, NULL),
(31, 49, 'NIS00136', 'Putri\r\n			', 'XI Adm. Perkantoran', '2021-2022', 'Administrasi Perkantoran', '86', '90', '89', NULL, 'Lulus', NULL, NULL),
(32, 50, 'NIS00137', 'Gisel\r\n			', 'XII Multimedia', '2021-2022', 'Multimedia', '86', '90', '80', NULL, 'Lulus', NULL, NULL),
(33, 51, 'NIS00138', 'Citra\r\n			', 'X Akuntansi', '2021-2022', 'Akuntansi', '86', '85', '89', NULL, 'Lulus', NULL, NULL),
(34, 52, 'NIS00139', 'Astri\r\n			', 'XI Adm. Perkantoran', '2021-2022', 'Administrasi Perkantoran', '87', '90', '89', NULL, 'Lulus', NULL, NULL),
(35, 53, 'NIS00140', 'Vira\r\n			', 'XII Multimedia', '2021-2022', 'Multimedia', '89', '80', '86', NULL, 'Lulus', NULL, NULL),
(36, 54, 'NIS00141', 'Wira\r\n			', 'XI Multimedia', '2021-2022', 'Multimedia', '86', '90', '89', NULL, 'Lulus', NULL, NULL),
(37, 55, 'NIS00143', 'Adi\r\n			', 'X Akuntansi', '2021-2022', 'Akuntansi', '86', '90', '89', NULL, 'Lulus', NULL, NULL),
(38, 56, 'NIS00144', 'Norul', 'XI Adm. Perkantoran', '2021-2022', 'Administrasi Perkantoran', '40', '20', '30', NULL, 'Tidak Lulus', NULL, NULL),
(39, 57, 'NIS00145', 'Yatik\r\n			', 'XII Multimedia', '2021-2022', 'Multimedia', '86', '90', '89', NULL, 'Lulus', NULL, NULL),
(40, 58, 'NIS00146', 'Dimas\r\n			', 'X Akuntansi', '2021-2022', 'Akuntansi', '86', '90', '89', NULL, 'Lulus', NULL, NULL),
(41, 59, 'NIS00147', 'Dio', 'XI Adm. Perkantoran', '2021-2022', 'Administrasi Perkantoran', '86', '90', '90', NULL, 'Tidak Lulus', NULL, NULL),
(42, 60, 'NIS00148', 'Dodik\r\n			', 'XII Multimedia', '2021-2022', 'Multimedia', '86', '90', '89', NULL, 'Lulus', NULL, NULL),
(43, 61, 'NIS00149', 'Rizki\r\n			', 'X Akuntansi', '2021-2022', 'Multimedia', '86', '90', '89', NULL, 'Lulus', NULL, NULL),
(44, 62, 'NIS00150', 'Reza\r\n			', 'XI Adm. Perkantoran', '2021-2022', 'Administrasi Perkantoran', '86', '90', '89', NULL, 'Lulus', NULL, NULL),
(45, 63, 'NIS00151', 'Mirza\r\n			', 'XII Multimedia', '2021-2022', 'Multimedia', '86', '90', '83', NULL, 'Lulus', NULL, NULL),
(46, 64, 'NIS00152', 'Iwan\r\n			', 'XI Multimedia', '2021-2022', 'Multimedia', '86', '84', '89', NULL, 'Lulus', NULL, NULL),
(47, 66, 'NIS00148', 'Dodik', 'XII Multimedia', '2022', 'Multimedia', '82', '82', '82', NULL, 'Lulus', NULL, NULL),
(48, 67, 'NIS00149 ', 'Rizki ', 'X Akuntansi', '2022', 'Akuntansi', '82', '82', '82', NULL, 'Lulus', NULL, NULL),
(49, 68, 'NIS00150', 'Reza ', 'XI Adm. Perkantoran', '2022', 'Administrasi Perkantoran', '82', '82', '82', NULL, 'Lulus', NULL, NULL),
(50, 69, 'NIS00151', 'Mirza\r\n			', 'XII Multimedia', '2022', 'Multimedia', '83', '83', '83', NULL, 'Lulus', NULL, NULL),
(51, 70, 'NIS00152', 'Iwan\r\n			', 'XI Multimedia', '2022', 'Multimedia', '84', '84', '84', NULL, 'Lulus', NULL, NULL),
(52, 34, 'NIS00122', 'Alim\r\n			', 'X Akuntansi', '2022', 'Multimedia', '89', '90', '80', NULL, 'Lulus', NULL, NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_pengguna`
--

CREATE TABLE `tbl_pengguna` (
  `pengguna_id` int NOT NULL,
  `pengguna_nama` varchar(50) DEFAULT NULL,
  `pengguna_moto` varchar(100) DEFAULT NULL,
  `pengguna_jenkel` varchar(2) DEFAULT NULL,
  `pengguna_username` varchar(30) DEFAULT NULL,
  `pengguna_password` varchar(35) DEFAULT NULL,
  `pengguna_tentang` text,
  `pengguna_email` varchar(50) DEFAULT NULL,
  `pengguna_nohp` varchar(20) DEFAULT NULL,
  `pengguna_facebook` varchar(35) DEFAULT NULL,
  `pengguna_twitter` varchar(35) DEFAULT NULL,
  `pengguna_linkdin` varchar(35) DEFAULT NULL,
  `pengguna_google_plus` varchar(35) DEFAULT NULL,
  `pengguna_status` int DEFAULT '1',
  `pengguna_level` varchar(20) DEFAULT NULL,
  `pengguna_register` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `pengguna_photo` varchar(40) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `tbl_pengguna`
--

INSERT INTO `tbl_pengguna` (`pengguna_id`, `pengguna_nama`, `pengguna_moto`, `pengguna_jenkel`, `pengguna_username`, `pengguna_password`, `pengguna_tentang`, `pengguna_email`, `pengguna_nohp`, `pengguna_facebook`, `pengguna_twitter`, `pengguna_linkdin`, `pengguna_google_plus`, `pengguna_status`, `pengguna_level`, `pengguna_register`, `pengguna_photo`) VALUES
(1, 'M Ilham H', 'Just do it', 'L', 'admin', 'e10adc3949ba59abbe56e057f20f883e', 'I am a mountainner. to me mountainerring is a life', 'muh.ilhamh17@gmail.com', '087846101513', 'facebook.com/m_fikri_setiadi', 'twitter.com/fiver_fiver', '', '', 1, 'admin', '2016-09-03 06:07:55', '5afc52f6293f0f543c4fc565d24bf27d.png'),
(5, 'Guru', NULL, 'L', 'guru', 'e10adc3949ba59abbe56e057f20f883e', NULL, 'guru@mail.com', '9848574847', NULL, NULL, NULL, NULL, 1, 'guru', '2021-11-30 05:32:34', '3067891c58c8f34e8659c08dd7f974c9.png'),
(6, 'Siswa', NULL, 'L', 'siswa', 'e10adc3949ba59abbe56e057f20f883e', NULL, 'siswa@mail.com', '085474937392', NULL, NULL, NULL, NULL, 1, 'siswa', '2021-11-30 05:34:02', 'c3dc084c1cae10a2faede27f9e0edd9f.png'),
(7, 'Pegawai', NULL, 'L', 'pegawai', 'e10adc3949ba59abbe56e057f20f883e', NULL, 'pegawai@mail.com', '729127', NULL, NULL, NULL, NULL, 1, 'pegawai', '2021-11-30 06:53:13', '9a1c0cdd5b769df9849599a7a80af694.png'),
(8, 'Provinsi', NULL, 'L', 'provinsi', 'e10adc3949ba59abbe56e057f20f883e', NULL, 'provinsi@mail.com', '0897364733', NULL, NULL, NULL, NULL, 1, 'provinsi', '2021-11-30 06:53:51', 'fe64b8307e643961d3903dca2a3d4ffe.png');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_pengumuman`
--

CREATE TABLE `tbl_pengumuman` (
  `pengumuman_id` int NOT NULL,
  `pengumuman_judul` varchar(150) DEFAULT NULL,
  `pengumuman_deskripsi` text,
  `pengumuman_tanggal` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `pengumuman_author` varchar(60) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `tbl_pengumuman`
--

INSERT INTO `tbl_pengumuman` (`pengumuman_id`, `pengumuman_judul`, `pengumuman_deskripsi`, `pengumuman_tanggal`, `pengumuman_author`) VALUES
(9, 'Pengumuman Rapat Ujian NU Maarif', 'Pengumuman Rapat Ujian NU Maarif pada bulan Maret 2022, dihadiri oleh seluruh karyawan dan beserta staff RT RW (Kabupaten) Surabaya\r\n', '2022-03-25 12:20:21', 'M Ilham H'),
(10, 'Pendataan Siswa', 'Pendataan SIswa dilakukan oleh karyawan RT RW (Kabupaten) Surabaya dihadiri oleh guru-guru SMK', '2022-03-25 12:23:00', 'M Ilham H'),
(11, 'Penataan Denah Ujian', 'Penataan Denah Ujian, dilakukan oleh karyawan RT RW (Kabupaten) beserta staf dalam rangka Ujian NU', '2022-03-25 12:23:44', 'M Ilham H'),
(12, 'Penempelan No ujian', 'Dihadiri oleh karyawan dan staf RT RW (Kabupaten) Surabaya', '2022-03-25 12:24:32', 'M Ilham H');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_pengunjung`
--

CREATE TABLE `tbl_pengunjung` (
  `pengunjung_id` int NOT NULL,
  `pengunjung_tanggal` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `pengunjung_ip` varchar(40) DEFAULT NULL,
  `pengunjung_perangkat` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `tbl_pengunjung`
--

INSERT INTO `tbl_pengunjung` (`pengunjung_id`, `pengunjung_tanggal`, `pengunjung_ip`, `pengunjung_perangkat`) VALUES
(930, '2018-08-09 08:04:59', '::1', 'Chrome'),
(931, '2021-11-30 05:03:53', '::1', 'Opera'),
(932, '2021-11-30 07:02:39', '182.1.69.67', 'Opera'),
(933, '2021-11-30 07:02:50', '149.154.161.19', 'Other'),
(934, '2021-11-30 08:35:31', '180.241.5.131', 'Opera'),
(935, '2021-11-30 08:38:46', '179.43.169.181', 'Firefox'),
(936, '2021-11-30 08:39:51', '195.146.37.241', 'Safari'),
(937, '2021-11-30 09:27:02', '140.213.58.187', 'Chrome'),
(938, '2021-11-30 09:28:14', '46.137.38.211', 'Firefox'),
(939, '2021-11-30 09:29:00', '180.253.166.2', 'Chrome'),
(940, '2021-11-30 09:53:39', '36.73.226.238', 'Opera'),
(941, '2021-11-30 11:33:31', '34.245.234.17', 'Firefox'),
(942, '2021-11-30 13:24:52', '54.221.27.173', 'Chrome'),
(943, '2021-11-30 17:50:39', '89.104.100.179', 'Chrome'),
(944, '2021-11-30 21:10:25', '195.146.37.241', 'Safari'),
(945, '2021-11-30 21:10:34', '179.43.169.181', 'Firefox'),
(946, '2021-12-01 02:29:44', '205.169.39.12', 'Chrome'),
(947, '2021-12-01 02:48:08', '65.155.30.101', 'Chrome'),
(948, '2021-12-01 05:16:55', '112.215.241.6', 'Chrome'),
(949, '2021-12-01 18:02:22', '89.104.101.203', 'Chrome'),
(950, '2021-12-01 23:04:45', '193.56.29.120', 'Chrome'),
(951, '2021-12-02 07:23:19', '::1', 'Opera'),
(952, '2021-12-02 16:49:47', '112.215.243.167', 'Chrome'),
(953, '2021-12-03 03:20:34', '193.56.29.120', 'Chrome'),
(954, '2021-12-03 10:42:55', '::1', 'Opera'),
(955, '2021-12-04 05:51:48', '::1', 'Chrome'),
(956, '2021-12-05 16:20:07', '::1', 'Chrome'),
(957, '2021-12-05 16:40:03', '127.0.0.1', 'Firefox'),
(958, '2021-12-06 04:23:17', '::1', 'Chrome'),
(959, '2021-12-06 22:56:27', '::1', 'Chrome'),
(960, '2021-12-07 17:05:07', '::1', 'Chrome'),
(961, '2021-12-09 06:32:28', '::1', 'Chrome'),
(962, '2021-12-10 07:37:57', '::1', 'Chrome'),
(963, '2021-12-11 09:16:35', '::1', 'Chrome'),
(964, '2021-12-13 13:44:13', '::1', 'Chrome'),
(965, '2021-12-14 01:58:57', '::1', 'Chrome'),
(966, '2021-12-14 14:57:28', '127.0.0.1', 'Firefox'),
(967, '2021-12-15 23:11:42', '::1', 'Chrome'),
(968, '2021-12-17 02:24:29', '::1', 'Chrome'),
(969, '2021-12-28 05:07:30', '127.0.0.1', 'Firefox'),
(970, '2021-12-28 06:50:33', '::1', 'Chrome'),
(971, '2021-12-28 17:26:57', '::1', 'Chrome'),
(972, '2021-12-31 04:29:18', '::1', 'Chrome'),
(973, '2022-01-03 10:04:51', '::1', 'Chrome'),
(974, '2022-01-05 16:17:30', '::1', 'Chrome'),
(975, '2022-01-06 03:39:34', '::1', 'Chrome'),
(976, '2022-01-10 13:02:27', '::1', 'Chrome'),
(977, '2022-02-02 01:28:08', '::1', 'Chrome'),
(978, '2022-03-07 02:53:59', '::1', 'Chrome'),
(979, '2022-03-13 03:48:16', '::1', 'Chrome'),
(980, '2022-03-14 11:40:00', '::1', 'Chrome'),
(981, '2022-03-18 03:25:11', '::1', 'Chrome'),
(982, '2022-03-21 05:18:04', '::1', 'Chrome'),
(983, '2022-03-23 04:04:39', '::1', 'Chrome'),
(984, '2022-03-25 05:37:49', '::1', 'Chrome'),
(985, '2022-03-26 01:00:21', '::1', 'Chrome'),
(986, '2022-04-01 12:01:09', '::1', 'Chrome'),
(987, '2022-04-01 23:27:14', '::1', 'Chrome'),
(988, '2022-04-03 15:23:47', '::1', 'Chrome'),
(989, '2022-04-04 04:30:50', '::1', 'Chrome'),
(990, '2022-04-05 02:34:27', '::1', 'Chrome'),
(991, '2022-04-06 14:54:59', '::1', 'Chrome'),
(992, '2022-04-14 04:29:58', '::1', 'Chrome'),
(993, '2022-04-15 20:53:37', '::1', 'Chrome'),
(994, '2022-04-18 17:21:04', '::1', 'Chrome'),
(995, '2022-04-22 03:18:40', '::1', 'Chrome'),
(996, '2022-04-26 04:23:35', '::1', 'Chrome'),
(997, '2022-05-12 04:21:29', '::1', 'Chrome'),
(998, '2022-05-14 14:00:39', '::1', 'Chrome'),
(999, '2022-05-15 03:10:47', '::1', 'Chrome'),
(1000, '2022-05-17 15:27:55', '::1', 'Chrome'),
(1001, '2022-05-18 02:14:38', '::1', 'Chrome'),
(1002, '2022-05-18 05:10:31', '127.0.0.1', 'Chrome'),
(1003, '2022-05-21 04:11:24', '::1', 'Chrome'),
(1004, '2022-06-12 06:45:52', '::1', 'Chrome'),
(1005, '2022-06-18 05:11:53', '::1', 'Chrome'),
(1006, '2022-06-19 14:31:55', '::1', 'Chrome'),
(1007, '2022-06-20 10:54:01', '::1', 'Chrome'),
(1008, '2022-06-28 05:58:41', '::1', 'Chrome'),
(1009, '2022-07-01 03:16:03', '::1', 'Chrome'),
(1010, '2022-07-04 00:36:38', '::1', 'Chrome'),
(1011, '2022-07-05 03:01:16', '::1', 'Chrome'),
(1012, '2024-07-29 10:06:31', '::1', 'Chrome'),
(1013, '2025-10-04 09:53:44', '::1', 'Chrome'),
(1014, '2025-10-08 05:58:53', '::1', 'Chrome'),
(1015, '2025-10-08 07:19:21', '127.0.0.1', 'Chrome');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_sistempembayaran`
--

CREATE TABLE `tbl_sistempembayaran` (
  `id` int NOT NULL,
  `nis_siswa` varchar(20) DEFAULT NULL,
  `nama_siswa` varchar(30) DEFAULT NULL,
  `kelas_jurusan1` varchar(20) DEFAULT NULL,
  `status_pembayaran` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `tbl_sistempembayaran`
--

INSERT INTO `tbl_sistempembayaran` (`id`, `nis_siswa`, `nama_siswa`, `kelas_jurusan1`, `status_pembayaran`) VALUES
(6, 'a', 'a', 'a', 'a');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_siswa`
--

CREATE TABLE `tbl_siswa` (
  `siswa_id` int NOT NULL,
  `siswa_nis` varchar(20) DEFAULT NULL,
  `siswa_nama` varchar(70) DEFAULT NULL,
  `siswa_jenkel` varchar(2) DEFAULT NULL,
  `siswa_kelas_id` int DEFAULT NULL,
  `siswa_photo` varchar(40) DEFAULT NULL,
  `siswa_mata_pelajaran` varchar(250) DEFAULT NULL,
  `siswa_guru_id` int DEFAULT NULL,
  `siswa_nama_guru` varchar(255) DEFAULT NULL,
  `siswa_status` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `tbl_siswa`
--

INSERT INTO `tbl_siswa` (`siswa_id`, `siswa_nis`, `siswa_nama`, `siswa_jenkel`, `siswa_kelas_id`, `siswa_photo`, `siswa_mata_pelajaran`, `siswa_guru_id`, `siswa_nama_guru`, `siswa_status`) VALUES
(34, 'NIS00122', 'Alim', 'L', 22, 'ee55bd93a6f94526bccb32d6312d7a61.JPG', NULL, 1, 'M izam', NULL),
(35, 'NIS00123', 'Nurul', 'L', 22, '32af616898137ba813d7d71fb4887d58.jpg', NULL, 2, 'Indah petiwi', NULL),
(36, 'NIS00124', 'Novi', 'L', 31, 'c6ca0df0c0133cf3f4b0f8525780f787.jpg', NULL, 3, 'Anisa Fitri', NULL),
(37, 'NIS00125', 'Hani', 'P', 22, '1eabf686fa6a65f26ffe95f62e3728f9.png', NULL, 4, 'Ima Ulfa', NULL),
(38, 'NIS00126', 'Raka', 'L', 26, '43e67b99b13b6b4267546c76ed9f50c9.jpg', NULL, 9, 'Andhika', NULL),
(39, 'NIS00127', 'Riko', 'L', 31, '781600b21d4d4b056df5326aa0976492.jpg', NULL, 10, 'Miya', NULL),
(40, '', '', '', 0, NULL, NULL, 0, '', NULL),
(41, 'NIS00128', 'Farid', 'L', 22, '10874fa126abd64429b993fd1c53e5e4.jpg', NULL, 12, 'Udin', NULL),
(42, 'NIS00129', 'Dani', 'L', 26, 'b52273f56298eff51ed1d4c14f347030.jpg', NULL, 13, 'Rahayu', NULL),
(43, 'NIS00130', 'Doni', 'L', 31, 'd467fab9f361f07b5f79d3eee65384ee.jpg', NULL, 14, 'Ajeng', NULL),
(44, 'NIS00131', 'Rafi', 'L', 27, '251aa73147ec9c1302f94dc0c6c5c119.png', NULL, 2, 'Indah petiwi', NULL),
(45, 'NIS00132', 'Adi', 'L', 22, '130c296db5d35e438743892d7164bc80.png', NULL, 1, 'M Fahmi', NULL),
(46, 'NIS00133', 'Edi', 'L', 26, 'e027c90c7d512af68310a991501b2d60.png', NULL, 1, 'M Fahmi', NULL),
(47, 'NIS00134', 'Udin', 'L', 31, '5efe9d640f2446aa31a7194129733375.png', NULL, 3, 'Anisa Fitri', NULL),
(48, 'NIS00135', 'Lala', 'P', 22, '3cab9c3acc80f5608cde199798585d64.jpg', NULL, 4, 'Ima Ulfa', NULL),
(49, 'NIS00136', 'Putri', 'P', 26, 'dd820eb1b352819fdc2146b4906ae9be.png', NULL, 9, 'Andhika', NULL),
(50, 'NIS00137', 'Gisel', 'P', 31, '0b7ba9ad0c43be25de321387f765dc31.png', NULL, 10, 'Miya', NULL),
(51, 'NIS00138', 'Citra', 'P', 22, '5ac7ef246a7868b291bedc6c548ccda2.jpg', NULL, 1, 'M Fahmi', NULL),
(52, 'NIS00139', 'Astri', 'P', 26, 'dd821b38921a68b6bc2d422452b5aaa2.png', NULL, 12, 'Udin', NULL),
(53, 'NIS00140', 'Vira', 'P', 31, 'ba182606a353ef1e8a9fb680dfc42dc0.jpg', NULL, 2, 'Indah petiwi', NULL),
(54, 'NIS00141', 'Wira', 'L', 27, 'bd32ffa5a8b9af81eec6ea1f3898f3f6.png', NULL, 9, 'Andhika', NULL),
(55, 'NIS00143', 'Adi', 'L', 22, '4b99078b6b1d644c9cb2b6c10a0d6990.png', NULL, 1, 'M Fahmi', NULL),
(56, 'NIS00144', 'Norul', 'L', 26, '46dde352a10eb0511ae3841886a98452.png', NULL, 2, 'Indah petiwi', NULL),
(57, 'NIS00145', 'Yatik', 'P', 31, 'ef815687c9883b28442996fa754f8219.png', NULL, 3, 'Anisa Fitri', NULL),
(58, 'NIS00146', 'Dimas', 'L', 22, '802a29100c46d2218f9001dc3d571536.png', NULL, 4, 'Ima Ulfa', NULL),
(59, 'NIS00147', 'Dio', 'L', 26, '46947119959943cecb9149bb49c824be.png', NULL, 9, 'Andhika', NULL),
(66, 'NIS00148', 'Dodik', 'L', 31, 'b1d577c1bc0315acc71235559d731e66.jpeg', NULL, 10, 'Miya', NULL),
(67, 'NIS00149 ', 'Rizki ', 'L', 22, '6e8cffc80bdbc803bce348d8f943084c.jpeg', NULL, 11, 'Maryam', NULL),
(68, 'NIS00150', 'Reza ', 'L', 26, 'f56aea5864626ae77439e70a4e4d1b53.jpeg', NULL, 12, 'Udin', NULL),
(69, 'NIS00151', 'Mirza', 'L', 31, 'e34741ca7abb93e28c1677de1bab3b36.jpeg', NULL, 13, 'Rahayu', NULL),
(70, 'NIS00152', 'Iwan', 'L', 27, '359d891cfd5b0cc9420efb63d9d7b93e.jpeg', NULL, 14, 'Ajeng', NULL),
(71, 'NIS00161', 'ilham', 'L', 22, '256214e755596cf61e0301c66960ffd3.jpg', NULL, 1, 'M izam', NULL),
(72, '89657', 'wahyu', 'L', 23, 'a8ad40064801fd0f8dc3259a3bd4a8b0.jpg', NULL, 2, 'Indah petiwi', NULL),
(73, 'NIS00171', 'Mirza', 'L', 22, NULL, NULL, 3, 'Anisa Fitri', NULL),
(74, '', 'Budi', 'L', 0, NULL, NULL, 0, '', NULL),
(75, '', 'Agus Her', 'L', 0, NULL, NULL, 0, '', NULL),
(76, '', 'aaaa', 'L', 0, 'd8b9ac2a86cbbd7e8dadc148f74843bf.jpeg', NULL, 0, '', NULL),
(77, '', 'aaaa', 'L', 0, '69ac9b9fe2338cd94f738ee6afa84e4c.jpeg', NULL, 0, '', NULL),
(78, '', 'Budi', 'L', 0, NULL, NULL, 0, '', NULL),
(79, '', 'Budi', 'L', 0, NULL, NULL, 0, 'Belum ditetapkan', NULL),
(80, NULL, 'Baudhaus', 'L', NULL, NULL, NULL, NULL, NULL, 'WNA'),
(81, NULL, 'msuhaus', 'L', NULL, NULL, NULL, NULL, NULL, 'WNI');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_testimoni`
--

CREATE TABLE `tbl_testimoni` (
  `testimoni_id` int NOT NULL,
  `testimoni_nama` varchar(30) DEFAULT NULL,
  `testimoni_isi` varchar(120) DEFAULT NULL,
  `testimoni_email` varchar(35) DEFAULT NULL,
  `testimoni_tanggal` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Struktur dari tabel `tbl_tulisan`
--

CREATE TABLE `tbl_tulisan` (
  `tulisan_id` int NOT NULL,
  `tulisan_judul` varchar(100) DEFAULT NULL,
  `tulisan_isi` text,
  `tulisan_tanggal` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `tulisan_kategori_id` int DEFAULT NULL,
  `tulisan_kategori_nama` varchar(30) DEFAULT NULL,
  `tulisan_views` int DEFAULT '0',
  `tulisan_gambar` varchar(40) DEFAULT NULL,
  `tulisan_pengguna_id` int DEFAULT NULL,
  `tulisan_author` varchar(40) DEFAULT NULL,
  `tulisan_img_slider` int NOT NULL DEFAULT '0',
  `tulisan_slug` varchar(200) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `tbl_tulisan`
--

INSERT INTO `tbl_tulisan` (`tulisan_id`, `tulisan_judul`, `tulisan_isi`, `tulisan_tanggal`, `tulisan_kategori_id`, `tulisan_kategori_nama`, `tulisan_views`, `tulisan_gambar`, `tulisan_pengguna_id`, `tulisan_author`, `tulisan_img_slider`, `tulisan_slug`) VALUES
(26, 'Berita Data Siswa yang terdaftar di RT RW (Kabupaten) sebanyak 30', '<p>Di RT RW (Kabupaten) Surabaya, menerima pendaftaran siswa baru untuk tahun ajaran 2021-2022 sebanyak 30 siswa&nbsp;</p>\r\n', '2021-12-06 15:01:31', 1, 'Pendidikan', 1, '1e91340d92dc8eee25b42c7c062419ee.png', 1, 'M Ilham H', 0, 'berita-data-siswa-yang-terdaftar-di-smk-wachid-hasyim-sebanyak-30'),
(27, 'Siswa RT RW (Kabupaten) bisa menjuarai lomba', '<p>Siswa RT RW (Kabupaten) bisa menjuarai lomba anatr SMK se-surabaya dan berhasil meraih juara 1&nbsp;</p>\r\n', '2021-12-06 23:28:07', 6, 'Prestasi', 1, '79bf8d4eb9d2e9a35c4d74f4eb698759.jpg', 1, 'M fadhil', 0, 'siswa-smk-wachid-hasyim-bisa-menjuarai-lomba'),
(28, 'Siswa RT RW (Kabupaten) belajar  perwakilan guru, dan dihadiri oleh siswa berjurusan Akuntansi, Adm ', '<p>Siswa RT RW (Kabupaten) belajar materi pembelajaran bersama perwakilan guru, dan dihadiri oleh siswa berjurusan Akuntansi, Adm Perkantoran, Multimedia tentang jurusan masing-masing</p>\r\n\r\n<p>&nbsp;</p>\r\n', '2021-12-06 23:30:02', 3, 'Sains', 1, 'ce8d48daa3125b7d9b430a2795bad312.jpg', 1, 'M Ilham H', 0, 'siswa-smk-wachid-hasyim-belajar--perwakilan-guru,-dan-dihadiri-oleh-siswa-berjurusan-akuntansi,-adm-perkantoran,-multimedia-tentang-jurusan-masing-masing'),
(29, 'Data Admin berhasil mengupdate foto profil', '<p>Data Admin berhasil mengupdate foto profil</p>\r\n', '2021-12-06 23:31:41', 1, 'Pendidikan', 1, '7ded27e214232b068f2ea0eb67fca949.png', 1, 'M Ilham H', 0, 'data-admin-berhasil-mengupdate-foto-profil'),
(30, 'Siswa RT RW (Kabupaten) berhasil mendapatkan pembelajaran di dalam lab, dalam pembelajaran Adm Perka', '<p>Siswa RT RW (Kabupaten) berhasil mendapatkan pembelajaran di dalam lab, dalam pembelajaran Adm Perkantoran, dan mereka melakukan dokumentasi foto bersama perwakilan karyawan</p>\r\n', '2021-12-06 23:36:28', 5, 'Penelitian', 1, '4c60095b87c1ea1dfcb4084d89b268c6.jpg', 1, 'M Ilham H', 0, 'siswa-smk-wachid-hasyim-berhasil-mendapatkan-pembelajaran-di-dalam-lab,-dalam-pembelajaran-adm-perkantoran,-dan-mereka-melakukan-dokumentasi-foto-bersama-perwakilan-karyawan'),
(31, 'Siswa RT RW (Kabupaten) belajar materi Teknik belajar fotografi', '<p>Siswa RT RW (Kabupaten) belajar materi Teknik belajar fotografi</p>\r\n', '2021-12-06 23:38:59', 2, 'Politik', 0, '7c3a45b3561484a3feaa807e033c57c2.jpg', 1, 'M fadhil', 0, 'siswa-smk-wachid-hasyim-belajar-materiteknik-belajar-fotografi');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_historyguru`
--

CREATE TABLE `tb_historyguru` (
  `id` int NOT NULL,
  `nip` varchar(20) NOT NULL,
  `nama_guru` varchar(30) NOT NULL,
  `kelas_jurusan1` varchar(20) NOT NULL,
  `kelas_jurusan2` varchar(20) NOT NULL,
  `tpelajaran` varchar(20) NOT NULL,
  `mata_pelajaran` varchar(20) NOT NULL,
  `status` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `tb_historyguru`
--

INSERT INTO `tb_historyguru` (`id`, `nip`, `nama_guru`, `kelas_jurusan1`, `kelas_jurusan2`, `tpelajaran`, `mata_pelajaran`, `status`) VALUES
(7, 'a', 'a', 'a', 'a', 'a', 'a', 'a'),
(8, 'b', 'b', 'b', 'b', 'b', 'b', 'b');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tb_historysiswa`
--

CREATE TABLE `tb_historysiswa` (
  `id` int NOT NULL,
  `nis_siswa` varchar(40) DEFAULT NULL,
  `nama_siswa` varchar(20) DEFAULT NULL,
  `kelas_jurusan1` varchar(20) DEFAULT NULL,
  `kelas_jurusan2` varchar(20) DEFAULT NULL,
  `tpelajaran` varchar(20) DEFAULT NULL,
  `mata_pelajaran` varchar(20) DEFAULT NULL,
  `status` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data untuk tabel `tb_historysiswa`
--

INSERT INTO `tb_historysiswa` (`id`, `nis_siswa`, `nama_siswa`, `kelas_jurusan1`, `kelas_jurusan2`, `tpelajaran`, `mata_pelajaran`, `status`) VALUES
(3, 'aa', 'aa', 'aa', 'aa', 'aa', 'aa', 'aa');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `tbl_absensi`
--
ALTER TABLE `tbl_absensi`
  ADD PRIMARY KEY (`id_absensi`);

--
-- Indeks untuk tabel `tbl_agenda`
--
ALTER TABLE `tbl_agenda`
  ADD PRIMARY KEY (`agenda_id`);

--
-- Indeks untuk tabel `tbl_album`
--
ALTER TABLE `tbl_album`
  ADD PRIMARY KEY (`album_id`),
  ADD KEY `album_pengguna_id` (`album_pengguna_id`);

--
-- Indeks untuk tabel `tbl_files`
--
ALTER TABLE `tbl_files`
  ADD PRIMARY KEY (`file_id`);

--
-- Indeks untuk tabel `tbl_galeri`
--
ALTER TABLE `tbl_galeri`
  ADD PRIMARY KEY (`galeri_id`),
  ADD KEY `galeri_album_id` (`galeri_album_id`),
  ADD KEY `galeri_pengguna_id` (`galeri_pengguna_id`);

--
-- Indeks untuk tabel `tbl_guru`
--
ALTER TABLE `tbl_guru`
  ADD PRIMARY KEY (`guru_id`);

--
-- Indeks untuk tabel `tbl_inbox`
--
ALTER TABLE `tbl_inbox`
  ADD PRIMARY KEY (`inbox_id`);

--
-- Indeks untuk tabel `tbl_kategori`
--
ALTER TABLE `tbl_kategori`
  ADD PRIMARY KEY (`kategori_id`);

--
-- Indeks untuk tabel `tbl_kelas`
--
ALTER TABLE `tbl_kelas`
  ADD PRIMARY KEY (`kelas_id`);

--
-- Indeks untuk tabel `tbl_komentar`
--
ALTER TABLE `tbl_komentar`
  ADD PRIMARY KEY (`komentar_id`),
  ADD KEY `komentar_tulisan_id` (`komentar_tulisan_id`);

--
-- Indeks untuk tabel `tbl_log_aktivitas`
--
ALTER TABLE `tbl_log_aktivitas`
  ADD PRIMARY KEY (`log_id`),
  ADD KEY `log_pengguna_id` (`log_pengguna_id`);

--
-- Indeks untuk tabel `tbl_nilai`
--
ALTER TABLE `tbl_nilai`
  ADD PRIMARY KEY (`nilai_id`);

--
-- Indeks untuk tabel `tbl_pengguna`
--
ALTER TABLE `tbl_pengguna`
  ADD PRIMARY KEY (`pengguna_id`);

--
-- Indeks untuk tabel `tbl_pengumuman`
--
ALTER TABLE `tbl_pengumuman`
  ADD PRIMARY KEY (`pengumuman_id`);

--
-- Indeks untuk tabel `tbl_pengunjung`
--
ALTER TABLE `tbl_pengunjung`
  ADD PRIMARY KEY (`pengunjung_id`);

--
-- Indeks untuk tabel `tbl_sistempembayaran`
--
ALTER TABLE `tbl_sistempembayaran`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `tbl_siswa`
--
ALTER TABLE `tbl_siswa`
  ADD PRIMARY KEY (`siswa_id`);

--
-- Indeks untuk tabel `tbl_testimoni`
--
ALTER TABLE `tbl_testimoni`
  ADD PRIMARY KEY (`testimoni_id`);

--
-- Indeks untuk tabel `tbl_tulisan`
--
ALTER TABLE `tbl_tulisan`
  ADD PRIMARY KEY (`tulisan_id`),
  ADD KEY `tulisan_kategori_id` (`tulisan_kategori_id`),
  ADD KEY `tulisan_pengguna_id` (`tulisan_pengguna_id`);

--
-- Indeks untuk tabel `tb_historyguru`
--
ALTER TABLE `tb_historyguru`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `tb_historysiswa`
--
ALTER TABLE `tb_historysiswa`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `tbl_absensi`
--
ALTER TABLE `tbl_absensi`
  MODIFY `id_absensi` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=98;

--
-- AUTO_INCREMENT untuk tabel `tbl_agenda`
--
ALTER TABLE `tbl_agenda`
  MODIFY `agenda_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT untuk tabel `tbl_album`
--
ALTER TABLE `tbl_album`
  MODIFY `album_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT untuk tabel `tbl_files`
--
ALTER TABLE `tbl_files`
  MODIFY `file_id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `tbl_galeri`
--
ALTER TABLE `tbl_galeri`
  MODIFY `galeri_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT untuk tabel `tbl_guru`
--
ALTER TABLE `tbl_guru`
  MODIFY `guru_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT untuk tabel `tbl_inbox`
--
ALTER TABLE `tbl_inbox`
  MODIFY `inbox_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `tbl_kategori`
--
ALTER TABLE `tbl_kategori`
  MODIFY `kategori_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT untuk tabel `tbl_kelas`
--
ALTER TABLE `tbl_kelas`
  MODIFY `kelas_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT untuk tabel `tbl_komentar`
--
ALTER TABLE `tbl_komentar`
  MODIFY `komentar_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `tbl_log_aktivitas`
--
ALTER TABLE `tbl_log_aktivitas`
  MODIFY `log_id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `tbl_nilai`
--
ALTER TABLE `tbl_nilai`
  MODIFY `nilai_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=53;

--
-- AUTO_INCREMENT untuk tabel `tbl_pengguna`
--
ALTER TABLE `tbl_pengguna`
  MODIFY `pengguna_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `tbl_pengumuman`
--
ALTER TABLE `tbl_pengumuman`
  MODIFY `pengumuman_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT untuk tabel `tbl_pengunjung`
--
ALTER TABLE `tbl_pengunjung`
  MODIFY `pengunjung_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1016;

--
-- AUTO_INCREMENT untuk tabel `tbl_sistempembayaran`
--
ALTER TABLE `tbl_sistempembayaran`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `tbl_siswa`
--
ALTER TABLE `tbl_siswa`
  MODIFY `siswa_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=82;

--
-- AUTO_INCREMENT untuk tabel `tbl_testimoni`
--
ALTER TABLE `tbl_testimoni`
  MODIFY `testimoni_id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `tbl_tulisan`
--
ALTER TABLE `tbl_tulisan`
  MODIFY `tulisan_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT untuk tabel `tb_historyguru`
--
ALTER TABLE `tb_historyguru`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT untuk tabel `tb_historysiswa`
--
ALTER TABLE `tb_historysiswa`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
