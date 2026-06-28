<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Doctor;

class DoctorSeeder extends Seeder
{
    public function run(): void
    {
        \Illuminate\Support\Facades\DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Doctor::truncate();
        \Illuminate\Support\Facades\DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        $doctors = [
            [
                'name' => 'dr. Tirta Mandira Hudhi, Sp.JP',
                'specialization' => 'Dokter Jantung',
                'experience' => 12,
                'rating' => 4.8,
                'price' => 85000,
                'location' => 'Rumah Sakit Jantung Jakarta',
                'address' => 'Jl. Matraman Raya No. 23, Palmeriam',
                'total_patients' => 1000,
                'total_reviews' => 450,
                'about' => 'dr. Tirta Mandira Hudhi merupakan Dokter Spesialis Jantung (Kardiolog) dengan pengalaman lebih dari 12 tahun. Beliau dikenal karena gaya komunikasinya yang santai, mudah dipahami, dan dekat dengan pasien. Selain memberikan perawatan medis yang optimal, dr. Tirta juga aktif mengedukasi masyarakat mengenai pentingnya menjaga kesehatan jantung dan gaya hidup sehat.',
                'schedule' => ['Kamis', 'Jumat', 'Rabu'],
                'education' => [
                    ['institution' => 'Universitas Gadjah Mada', 'degree' => 'Pendidikan Dokter Umum'],
                    ['institution' => 'Institut Teknologi Bandung', 'degree' => 'Cardiology Fellowship'],
                ],
                'reviews' => [
                    ['name' => 'Udin', 'rating' => 5, 'time' => '2 Hari Yang Lalu', 'comment' => 'dr. Tirta sangat profesional dan ramah. Beliau menjelaskan kondisi saya dengan jelas serta membuat saya merasa nyaman selama konsultasi. Sangat direkomendasikan!'],
                ],
            ],
            [
                'name' => 'dr. Gia Pratama Putra',
                'specialization' => 'Dokter Umum',
                'experience' => 7,
                'rating' => 4.9,
                'price' => 50000,
                'location' => 'Rumah Sakit Prikasin Jakarta',
                'address' => 'Jl. Prikasin No. 10, Jakarta Pusat',
                'total_patients' => 800,
                'total_reviews' => 320,
                'about' => 'dr. Gia Pratama Putra adalah dokter umum berpengalaman yang berfokus pada pelayanan kesehatan preventif dan kuratif. Beliau dikenal ramah dan teliti dalam menangani setiap pasien.',
                'schedule' => ['Senin', 'Selasa', 'Kamis', 'Jumat'],
                'education' => [
                    ['institution' => 'Universitas Indonesia', 'degree' => 'Pendidikan Dokter Umum'],
                ],
                'reviews' => [
                    ['name' => 'Andi', 'rating' => 5, 'time' => '3 Hari Yang Lalu', 'comment' => 'Dokter yang sangat baik dan sabar dalam menjelaskan kondisi kesehatan saya. Pelayanannya memuaskan!'],
                ],
            ],
            [
                'name' => 'drg. Mirza Mangku Anom, Sp.KG',
                'specialization' => 'Dokter Gigi',
                'experience' => 9,
                'rating' => 4.7,
                'price' => 30000,
                'location' => 'Klinik Diagnostik Rapha Kendari',
                'address' => 'Jl. Sao-Sao No. 15, Kendari',
                'total_patients' => 600,
                'total_reviews' => 280,
                'about' => 'drg. Mirza Mangku Anom adalah dokter gigi spesialis konservasi gigi dengan pengalaman lebih dari 9 tahun. Beliau ahli dalam penanganan gigi berlubang, perawatan saluran akar, dan estetika gigi.',
                'schedule' => ['Senin', 'Rabu', 'Jumat', 'Sabtu'],
                'education' => [
                    ['institution' => 'Universitas Hasanuddin', 'degree' => 'Pendidikan Dokter Gigi'],
                    ['institution' => 'Universitas Indonesia', 'degree' => 'Spesialis Konservasi Gigi'],
                ],
                'reviews' => [
                    ['name' => 'Siti', 'rating' => 5, 'time' => '1 Minggu Yang Lalu', 'comment' => 'Sangat profesional dan tidak terasa sakit sama sekali. Dokternya ramah dan kliniknya bersih!'],
                ],
            ],
            [
                'name' => 'dr. Ikhsanuddin Qothi',
                'specialization' => 'Dokter Umum',
                'experience' => 5,
                'rating' => 4.8,
                'price' => 90000,
                'location' => 'Rumah Sakit Bhayangkara Kendari',
                'address' => 'Jl. Ahmad Yani No. 45, Kendari',
                'total_patients' => 500,
                'total_reviews' => 210,
                'about' => 'dr. Ikhsanuddin Qothi adalah dokter umum muda yang berdedikasi tinggi dalam memberikan pelayanan kesehatan terbaik. Beliau aktif dalam program kesehatan masyarakat di Kendari.',
                'schedule' => ['Selasa', 'Rabu', 'Kamis', 'Sabtu'],
                'education' => [
                    ['institution' => 'Universitas Halu Oleo', 'degree' => 'Pendidikan Dokter Umum'],
                ],
                'reviews' => [
                    ['name' => 'Budi', 'rating' => 4, 'time' => '5 Hari Yang Lalu', 'comment' => 'Dokter yang baik dan informatif. Penjelasannya mudah dipahami dan memberikan solusi yang tepat.'],
                ],
            ],
            [
                'name' => 'dr. Rina Kusuma, Sp.M',
                'specialization' => 'Dokter Mata',
                'experience' => 10,
                'rating' => 4.8,
                'price' => 150000,
                'location' => 'RS Mata Kendari',
                'address' => 'Jl. Malik Raya No. 8, Kendari',
                'total_patients' => 750,
                'total_reviews' => 380,
                'about' => 'dr. Rina Kusuma adalah spesialis mata berpengalaman dengan keahlian di bidang refraksi, bedah katarak, dan penyakit retina. Beliau dikenal teliti dan sangat memperhatikan kenyamanan pasien.',
                'schedule' => ['Selasa', 'Kamis', 'Sabtu'],
                'education' => [
                    ['institution' => 'Universitas Airlangga', 'degree' => 'Pendidikan Dokter Umum'],
                    ['institution' => 'Universitas Gadjah Mada', 'degree' => 'Spesialis Ilmu Kesehatan Mata'],
                ],
                'reviews' => [
                    ['name' => 'Dewi', 'rating' => 5, 'time' => '2 Minggu Yang Lalu', 'comment' => 'dr. Rina sangat teliti dan sabar. Kondisi mata saya ditangani dengan sangat baik. Terima kasih!'],
                ],
            ],
            [
                'name' => 'dr. Ahmad Fauzi, Sp.S',
                'specialization' => 'Dokter Saraf',
                'experience' => 12,
                'rating' => 4.6,
                'price' => 175000,
                'location' => 'RS Bahteramas Kendari',
                'address' => 'Jl. P. Mokodompit No. 1, Kendari',
                'total_patients' => 650,
                'total_reviews' => 290,
                'about' => 'dr. Ahmad Fauzi adalah spesialis saraf berpengalaman dalam penanganan migrain, stroke, epilepsi, dan gangguan saraf lainnya. Beliau aktif dalam penelitian neurologi di Indonesia.',
                'schedule' => ['Senin', 'Selasa', 'Kamis'],
                'education' => [
                    ['institution' => 'Universitas Indonesia', 'degree' => 'Pendidikan Dokter Umum'],
                    ['institution' => 'Universitas Gadjah Mada', 'degree' => 'Spesialis Neurologi'],
                ],
                'reviews' => [
                    ['name' => 'Rudi', 'rating' => 5, 'time' => '1 Minggu Yang Lalu', 'comment' => 'Dokter yang sangat kompeten dalam bidangnya. Migrain saya berhasil ditangani dengan baik!'],
                ],
            ],
        ];

        foreach ($doctors as $doctor) {
            Doctor::create($doctor);
        }
    }
}