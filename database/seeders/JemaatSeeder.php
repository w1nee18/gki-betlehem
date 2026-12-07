<?php

namespace Database\Seeders;

use App\Models\Jemaat;
use App\Models\Sektor;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class JemaatSeeder extends Seeder
{
    public function run(): void
    {
        $sektors = Sektor::all();
        if ($sektors->isEmpty()) {
            return;
        }

        $maleFirstNames = [
            'Albert', 'Alexander', 'Alexmin', 'Andreas', 'Antonius', 'Barnabas', 'Bastian', 'Charles',
            'Christian', 'Daniel', 'Daud', 'David', 'Demianus', 'Dominikus', 'Eduard', 'Elias', 'Elihut',
            'Emanuel', 'Ferry', 'Frans', 'Frengky', 'Gabriel', 'George', 'Gerson', 'Hans', 'Hengki',
            'Herman', 'Hofni', 'Immanuel', 'Jacob', 'James', 'Jitro', 'Joel', 'Johan', 'Johannes',
            'John', 'Jonathan', 'Josef', 'Julius', 'Kamasan', 'Karel', 'Lukas', 'Maklon', 'Manuel',
            'Markus', 'Marten', 'Mathias', 'Mesach', 'Michael', 'Mozes', 'Natan', 'Nelson', 'Nikolas',
            'Obet', 'Origenes', 'Paulus', 'Petrus', 'Philip', 'Richard', 'Robert', 'Ronald', 'Samuel',
            'Sefnat', 'Simon', 'Simson', 'Stefanus', 'Thomas', 'Victor', 'Wempi', 'Yakob', 'Yance',
            'Yastrik', 'Yermias', 'Yoel', 'Yohanes', 'Yonas', 'Yordan', 'Yorgen', 'Yosep', 'Yusak'
        ];

        $femaleFirstNames = [
            'Agnes', 'Agustina', 'Amelia', 'Anna', 'Awila', 'Caroline', 'Debora', 'Dina', 'Dorkas',
            'Elisabeth', 'Elsye', 'Enggelina', 'Ester', 'Estefina', 'Eva', 'Febiola', 'Fransina', 'Frida',
            'Grace', 'Hanna', 'Helena', 'Hermelina', 'Hulda', 'Ina', 'Jean', 'Jeni', 'Jessica', 'Juli',
            'Juney', 'Karolina', 'Kristina', 'Lea', 'Lenora', 'Liliane', 'Magdalena', 'Maria', 'Marta',
            'Martafina', 'Martina', 'Meylani', 'Mila', 'Naomi', 'Neta', 'Noverianti', 'Novita', 'Paulina',
            'Priskila', 'Rachel', 'Rebeca', 'Regina', 'Ribka', 'Rina', 'Rosita', 'Rusmina', 'Ruth',
            'Salome', 'Sara', 'Sarah', 'Silpa', 'Susana', 'Tabita', 'Terecia', 'Theresia', 'Tri',
            'Veronika', 'Vivi', 'Wiwik', 'Yakomina', 'Yoice', 'Yosefina', 'Yuliana', 'Yulensa'
        ];

        $lastNames = [
            'Abidondifu', 'Amo', 'Anderi', 'Ap', 'Aronggear', 'Arobaya', 'Asyerem', 'Awom', 'Berotabui',
            'Boseren', 'Datoalin', 'Darundas', 'Dimalouw', 'Fakdawer', 'Gebze', 'Hesegem', 'Himber',
            'Hutagalung', 'Inaury', 'Jakarimilena', 'Janakaimu', 'Jango', 'Jawan', 'Kayo', 'Kiam', 'Kmur',
            'Korwa', 'Kowi', 'Kruway', 'Kutumun', 'Labatar', 'Luwunaung', 'Mandosir', 'Manggraprouw',
            'Marantika', 'Mauri', 'Mbaubedari', 'Miosido', 'Monim', 'Morimuzendi', 'Muabuay', 'Mustamu',
            'Nally', 'Napo', 'Nasendi', 'Nerotou', 'Ngaderman', 'Numberi', 'Nunaki', 'Ondoafo', 'Opada',
            'Osbabur', 'Paila', 'Pantow', 'Paonganan', 'Pimpin', 'Poniman', 'Robaha', 'Rombe', 'Rosmawati',
            'Rumadas', 'Rumainum', 'Rumakiek', 'Rumbekwan', 'Rumbewas', 'Rumbiak', 'Rumkabu', 'Rumaropen',
            'Rumpaidus', 'Sables', 'Salakay', 'Sarwom', 'Sawaki', 'Sawen', 'Sembor', 'Seo', 'Sesa',
            'Silaban', 'Simanungkalit', 'Simbiak', 'Sumbari', 'Supusepa', 'Taberima', 'Tabibiati', 'Tanate',
            'Tarigan', 'Tenau', 'Teno', 'Wambrauw', 'Wanggai', 'Wanggober', 'Wapay', 'Waromi', 'Warwe',
            'Watofa', 'Wayoi', 'Wempi', 'Weyai', 'Wiay', 'Worumi', 'Yappen', 'Yappo', 'Yoku'
        ];

        $places = ['Jayapura', 'Biak', 'Serui', 'Sorong', 'Manokwari', 'Nabire', 'Merauke', 'Wamena', 'Timika', 'Sarmi'];
        
        $streets = [
            'Jl. Dr. Sam Ratulangi No. ', 'Jl. Kesehatan Dok II No. ', 'Jl. Pemuda Dok V No. ',
            'Jl. Trikora Dok V Atas No. ', 'Jl. Percetakan Negara No. ', 'Jl. Ahmad Yani No. ',
            'Jl. Bhayangkara No. ', 'Jl. Pasir Dua No. ', 'Jl. Angkasa Raya No. ', 'Jl. APO Kali No. ',
            'Jl. APO Bukit No. ', 'Jl. Hamadi Pantai No. ', 'Jl. Argapura No. ', 'Jl. Entrop No. '
        ];

        $jobs = [
            'PNS', 'Tenaga Medis / Perawat', 'Dokter', 'Guru', 'Dosen', 'Wiraswasta',
            'Pegawai BUMN', 'Pegawai Swasta', 'Mahasiswa', 'Pelajar', 'TNI/Polri',
            'Pensiunan', 'Rohaniwan', 'Ibu Rumah Tangga'
        ];

        $educations = ['SD', 'SMP', 'SMA/SMK', 'D3', 'S1', 'S2', 'S3'];
        $maritalStatuses = ['Belum Menikah', 'Menikah', 'Menikah', 'Menikah', 'Cerai', 'Janda', 'Duda'];
        $membershipStatuses = ['Aktif', 'Aktif', 'Aktif', 'Aktif', 'Aktif', 'Aktif', 'Aktif', 'Tidak Aktif', 'Pindah'];

        $existingNiks = Jemaat::pluck('nik')->filter()->toArray();

        $records = [];
        $fakerCount = 150;

        for ($i = 1; $i <= $fakerCount; $i++) {
            $gender = (rand(1, 100) <= 52) ? 'L' : 'P';
            $firstName = ($gender === 'L') 
                ? $maleFirstNames[array_rand($maleFirstNames)] 
                : $femaleFirstNames[array_rand($femaleFirstNames)];
            
            $lastName1 = $lastNames[array_rand($lastNames)];
            
            $fullName = (rand(1, 100) <= 30) 
                ? $firstName . ' ' . $lastName1 . '/' . $lastNames[array_rand($lastNames)]
                : $firstName . ' ' . $lastName1;

            $birthYear = rand(1955, 2018);
            $birthMonth = rand(1, 12);
            $birthDay = rand(1, 28);
            $birthDate = Carbon::create($birthYear, $birthMonth, $birthDay)->format('Y-m-d');
            $age = Carbon::now()->year - $birthYear;

            do {
                $nikDay = str_pad((string) ($gender === 'P' ? $birthDay + 40 : $birthDay), 2, '0', STR_PAD_LEFT);
                $nikMonth = str_pad((string) $birthMonth, 2, '0', STR_PAD_LEFT);
                $nikYear = substr((string) $birthYear, -2);
                $nik = '917101' . $nikDay . $nikMonth . $nikYear . str_pad((string) rand(1, 9999), 4, '0', STR_PAD_LEFT);
            } while (in_array($nik, $existingNiks));
            $existingNiks[] = $nik;

            $sektor = $sektors->random();
            $address = $streets[array_rand($streets)] . rand(1, 120) . ', Jayapura';
            $phone = '08' . rand(11, 23) . rand(10000000, 99999999);
            $cleanName = strtolower(preg_replace('/[^a-zA-Z]/', '', $firstName . $lastName1));
            $email = (rand(1, 100) <= 75) ? $cleanName . rand(10, 99) . '@gmail.com' : null;

            if ($age < 18) {
                $marital = 'Belum Menikah';
                $job = ($age < 6) ? 'Belum Bekerja' : 'Pelajar';
                $education = ($age < 12) ? 'SD' : 'SMP';
            } elseif ($age <= 23) {
                $marital = 'Belum Menikah';
                $job = (rand(1, 100) <= 70) ? 'Mahasiswa' : $jobs[array_rand($jobs)];
                $education = 'SMA/SMK';
            } else {
                $marital = $maritalStatuses[array_rand($maritalStatuses)];
                $job = $jobs[array_rand($jobs)];
                $education = $educations[array_rand($educations)];
            }

            $statusBaptis = (rand(1, 100) <= 90);
            $tanggalBaptis = $statusBaptis ? Carbon::create($birthYear + rand(0, 5), rand(1, 12), rand(1, 28))->format('Y-m-d') : null;

            $statusSidi = ($statusBaptis && $age >= 17 && rand(1, 100) <= 85);
            $tanggalSidi = $statusSidi ? Carbon::create($birthYear + rand(16, 20), rand(1, 12), rand(1, 28))->format('Y-m-d') : null;

            $joinYear = max($birthYear + 5, rand(2005, 2024));
            $joinDate = Carbon::create($joinYear, rand(1, 12), rand(1, 28))->format('Y-m-d');

            $records[] = [
                'id_sektor' => $sektor->id,
                'nik' => $nik,
                'nama' => $fullName,
                'jenis_kelamin' => $gender,
                'tempat_lahir' => $places[array_rand($places)],
                'tanggal_lahir' => $birthDate,
                'alamat' => $address,
                'no_tlp' => $phone,
                'email' => $email,
                'foto' => null,
                'status_perkawinan' => $marital,
                'status_keanggotaan' => $membershipStatuses[array_rand($membershipStatuses)],
                'tanggal_bergabung' => $joinDate,
                'status_baptis' => $statusBaptis,
                'tanggal_baptis' => $tanggalBaptis,
                'status_sidi' => $statusSidi,
                'tanggal_sidi' => $tanggalSidi,
                'pekerjaan' => $job,
                'pendidikan_terakhir' => $education,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        foreach (array_chunk($records, 50) as $chunk) {
            Jemaat::insert($chunk);
        }
    }
}
