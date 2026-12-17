<?php

namespace App\Libraries;

/**
 * Master Katalog Resmi SBU:
 * - Jasa Konstruksi (16 Klasifikasi / Sektor, 130 Subklasifikasi — Kode KBLI & Subklasifikasi resmi)
 * - Non Jasa Konstruksi (22 Bidang/Layanan, 128 Subbidang/Sublayanan — Lampiran 4a, 4b, 4c, 4d JUKLAK 2014)
 */
class SbuCatalog
{
    /**
     * Katalog hierarkis lengkap:
     * 'Jasa Konstruksi' => [ ['code' => 'AR', 'name' => 'Klasifikasi Arsitektur', 'group' => '...', 'items' => [...]], ... ]
     * 'Non Jasa Konstruksi' => [ ['code' => '1.01', 'name' => 'Pengembangan Pertanian dan Perdesaan', 'group' => '...', 'items' => [...]], ... ]
     */
    public static function getHierarchy(): array
    {
        return [
            'Jasa Konstruksi' => [
                [
                    'code'  => 'AR',
                    'name'  => 'Klasifikasi Arsitektur',
                    'group' => 'Jasa Konsultansi Konstruksi',
                    'items' => [
                        ['kode' => 'AR001', 'kbli' => '71101', 'judul' => 'Jasa Arsitektural Bangunan Gedung Hunian dan Non Hunian'],
                        ['kode' => 'AR002', 'kbli' => '71101', 'judul' => 'Jasa Arsitektural Lainnya'],
                        ['kode' => 'AR003', 'kbli' => '74120', 'judul' => 'Jasa Desain Interior pada Bangunan Gedung dan Bangunan Sipil'],
                    ],
                ],
                [
                    'code'  => 'RK',
                    'name'  => 'Klasifikasi Rekayasa',
                    'group' => 'Jasa Konsultansi Konstruksi',
                    'items' => [
                        ['kode' => 'RK001', 'kbli' => '71102', 'judul' => 'Jasa Rekayasa Konstruksi Bangunan Gedung Hunian dan Nonhunian'],
                        ['kode' => 'RK002', 'kbli' => '71102', 'judul' => 'Jasa Rekayasa Pekerjaan Teknik Sipil Sumber Daya Air'],
                        ['kode' => 'RK003', 'kbli' => '71102', 'judul' => 'Jasa Rekayasa Pekerjaan Teknik Sipil Transportasi'],
                        ['kode' => 'RK004', 'kbli' => '71102', 'judul' => 'Jasa Rekayasa Pekerjaan Mekanikal Dalam Bangunan'],
                        ['kode' => 'RK005', 'kbli' => '71102', 'judul' => 'Jasa Rekayasa Lainnya'],
                    ],
                ],
                [
                    'code'  => 'RT',
                    'name'  => 'Klasifikasi Rekayasa Terpadu',
                    'group' => 'Jasa Konsultansi Konstruksi',
                    'items' => [
                        ['kode' => 'RT001', 'kbli' => '70209', 'judul' => 'Jasa Pelayanan Studi Investasi Infrastruktur'],
                        ['kode' => 'RT002', 'kbli' => '71102', 'judul' => 'Jasa Rekayasa Konstruksi Pembangkit, Jaringan Transmisi, Gardu Induk, dan Distribusi Tenaga Listrik'],
                        ['kode' => 'RT003', 'kbli' => '71102', 'judul' => 'Jasa Rekayasa Proses Industrial, Produksi, dan Fasilitas Produksi'],
                    ],
                ],
                [
                    'code'  => 'AL',
                    'name'  => 'Klasifikasi Arsitektur Lanskap dan Perencanaan Wilayah',
                    'group' => 'Jasa Konsultansi Konstruksi',
                    'items' => [
                        ['kode' => 'AL001', 'kbli' => '71101', 'judul' => 'Jasa Pengembangan Pemanfaatan Ruang'],
                        ['kode' => 'AL002', 'kbli' => '71101', 'judul' => 'Jasa Pengembangan Wilayah'],
                        ['kode' => 'AL003', 'kbli' => '71101', 'judul' => 'Jasa Pengembangan Perkotaan'],
                        ['kode' => 'AL004', 'kbli' => '71101', 'judul' => 'Jasa Pengembangan Lingkungan Bangunan dan Lanskap'],
                    ],
                ],
                [
                    'code'  => 'IT',
                    'name'  => 'Klasifikasi Konsultansi Ilmiah dan Teknis',
                    'group' => 'Jasa Konsultansi Konstruksi',
                    'items' => [
                        ['kode' => 'IT001', 'kbli' => '71102', 'judul' => 'Jasa Pembuatan Prospektus Geologi dan Geofisika'],
                        ['kode' => 'IT002', 'kbli' => '71102', 'judul' => 'Jasa Konsultansi Ilmiah dan Teknis Bawah Tanah'],
                        ['kode' => 'IT003', 'kbli' => '71102', 'judul' => 'Jasa Konsultansi Ilmiah dan Teknis Permukaan Tanah dan Pembuatan Peta'],
                        ['kode' => 'IT004', 'kbli' => '71102', 'judul' => 'Jasa Konsultansi Ilmiah dan Teknis Prasarana dan Sarana Umum'],
                        ['kode' => 'IT005', 'kbli' => '71102', 'judul' => 'Jasa Konsultansi Ilmiah dan Teknis Konstruksi Sistem Kendali Lalu Lintas (Badan Usaha)'],
                        ['kode' => 'IT006', 'kbli' => '71102', 'judul' => 'Jasa Konsultansi Ilmiah dan Teknis Konstruksi Sistem Kendali Lalu Lintas (Usaha Orang Perseorangan)'],
                        ['kode' => 'IT007', 'kbli' => '71102', 'judul' => 'Jasa Konsultansi Ilmiah dan Teknis Hidrolika, Hidrologi dan Oceanography (Badan Usaha)'],
                        ['kode' => 'IT008', 'kbli' => '71102', 'judul' => 'Jasa Konsultansi Ilmiah dan Teknis Hidrolika, Hidrologi dan Oceanography (Usaha Orang Perseorangan)'],
                    ],
                ],
                [
                    'code'  => 'AT',
                    'name'  => 'Klasifikasi Pengujian dan Analisa Teknis',
                    'group' => 'Jasa Konsultansi Konstruksi',
                    'items' => [
                        ['kode' => 'AT001', 'kbli' => '71102', 'judul' => 'Jasa Pengujian dan Analisis Teknis Geologi, Geofisika dan Geokimia'],
                        ['kode' => 'AT002', 'kbli' => '71102', 'judul' => 'Jasa Pengujian dan Analisis Teknis Komposisi dan Tingkat Kemurnian'],
                        ['kode' => 'AT003', 'kbli' => '71102', 'judul' => 'Jasa Pengujian Hasil Pekerjaan Konstruksi dan Fasilitas Laboratorium'],
                        ['kode' => 'AT004', 'kbli' => '71202', 'judul' => 'Jasa Pengujian dan Analisis Teknis Parameter Fisikal'],
                        ['kode' => 'AT005', 'kbli' => '71102', 'judul' => 'Jasa Pengujian dan Analisis Teknis Hidrolika, Hidrologi dan Oceanography'],
                        ['kode' => 'AT006', 'kbli' => '71202', 'judul' => 'Jasa Pengujian dan Analisis Akustik dan Vibrator Gedung Hunian dan Nonhunian'],
                        ['kode' => 'AT007', 'kbli' => '71206', 'judul' => 'Jasa Commissioning Proses Industrial'],
                    ],
                ],
                [
                    'code'  => 'BG',
                    'name'  => 'Klasifikasi Bangunan Gedung',
                    'group' => 'Pekerjaan Konstruksi',
                    'items' => [
                        ['kode' => 'BG001', 'kbli' => '41011', 'judul' => 'Konstruksi Gedung Hunian'],
                        ['kode' => 'BG002', 'kbli' => '41012', 'judul' => 'Konstruksi Gedung Perkantoran'],
                        ['kode' => 'BG003', 'kbli' => '41013', 'judul' => 'Konstruksi Gedung Industri'],
                        ['kode' => 'BG004', 'kbli' => '41014', 'judul' => 'Konstruksi Gedung Perbelanjaan'],
                        ['kode' => 'BG005', 'kbli' => '41015', 'judul' => 'Konstruksi Gedung Kesehatan'],
                        ['kode' => 'BG006', 'kbli' => '41016', 'judul' => 'Konstruksi Gedung Pendidikan'],
                        ['kode' => 'BG007', 'kbli' => '41017', 'judul' => 'Konstruksi Gedung Penginapan'],
                        ['kode' => 'BG008', 'kbli' => '41018', 'judul' => 'Konstruksi Gedung Tempat Hiburan dan Olahraga'],
                        ['kode' => 'BG009', 'kbli' => '41019', 'judul' => 'Konstruksi Gedung Lainnya'],
                    ],
                ],
                [
                    'code'  => 'BS',
                    'name'  => 'Klasifikasi Bangunan Sipil',
                    'group' => 'Pekerjaan Konstruksi',
                    'items' => [
                        ['kode' => 'BS001', 'kbli' => '42101', 'judul' => 'Konstruksi Bangunan Sipil Jalan'],
                        ['kode' => 'BS002', 'kbli' => '42102', 'judul' => 'Bangunan Sipil Jembatan, Jalan Layang, Fly Over, dan Underpass'],
                        ['kode' => 'BS003', 'kbli' => '42103', 'judul' => 'Konstruksi Jalan Rel'],
                        ['kode' => 'BS004', 'kbli' => '42201', 'judul' => 'Konstruksi Jaringan Irigasi dan Drainase'],
                        ['kode' => 'BS005', 'kbli' => '42202', 'judul' => 'Konstruksi Bangunan Sipil Pengolahan Air Bersih'],
                        ['kode' => 'BS006', 'kbli' => '42203', 'judul' => 'Konstruksi Bangunan Sipil Prasarana dan Sarana Sistem Pengolahan Limbah Padat, Cair, dan Gas'],
                        ['kode' => 'BS007', 'kbli' => '42204', 'judul' => 'Konstruksi Bangunan Sipil Elektrikal'],
                        ['kode' => 'BS008', 'kbli' => '42205', 'judul' => 'Konstruksi Bangunan Sipil Telekomunikasi untuk Prasarana Transportasi'],
                        ['kode' => 'BS009', 'kbli' => '42206', 'judul' => 'Konstruksi Sentral Telekomunikasi'],
                        ['kode' => 'BS010', 'kbli' => '42911', 'judul' => 'Konstruksi Bangunan Prasarana Sumber Daya Air'],
                        ['kode' => 'BS011', 'kbli' => '42912', 'judul' => 'Konstruksi Bangunan Pelabuhan Bukan Perikanan'],
                        ['kode' => 'BS012', 'kbli' => '42913', 'judul' => 'Konstruksi Bangunan Pelabuhan Perikanan'],
                        ['kode' => 'BS013', 'kbli' => '42915', 'judul' => 'Konstruksi Bangunan Sipil Minyak dan Gas Bumi'],
                        ['kode' => 'BS014', 'kbli' => '42916', 'judul' => 'Konstruksi Bangunan Sipil Pertambangan'],
                        ['kode' => 'BS015', 'kbli' => '42917', 'judul' => 'Konstruksi Bangunan Sipil Panas Bumi'],
                        ['kode' => 'BS016', 'kbli' => '42918', 'judul' => 'Konstruksi Bangunan Sipil Fasilitas Olah Raga'],
                        ['kode' => 'BS017', 'kbli' => '42919', 'judul' => 'Konstruksi Bangunan Sipil Lainnya Ytdl'],
                        ['kode' => 'BS018', 'kbli' => '42923', 'judul' => 'Konstruksi Bangunan Sipil Fasilitas Pengolahan Produk Kimia, Petrokimia, Farmasi, dan Industri Lainnya'],
                        ['kode' => 'BS019', 'kbli' => '42924', 'judul' => 'Konstruksi Bangunan Sipil Fasilitas Militer dan Peluncuran Satelit'],
                        ['kode' => 'BS020', 'kbli' => '42209', 'judul' => 'Konstruksi Jaringan Irigasi, Komunikasi, dan Limbah Lainnya'],
                    ],
                ],
                [
                    'code'  => 'PL',
                    'name'  => 'Klasifikasi Persiapan',
                    'group' => 'Pekerjaan Konstruksi',
                    'items' => [
                        ['kode' => 'PL001', 'kbli' => '43110', 'judul' => 'Pembongkaran Bangunan'],
                        ['kode' => 'PL002', 'kbli' => '42914', 'judul' => 'Pengerukan'],
                        ['kode' => 'PL003', 'kbli' => '43120', 'judul' => 'Penyiapan Lahan Konstruksi'],
                        ['kode' => 'PL004', 'kbli' => '43120', 'judul' => 'Pekerjaan Tanah'],
                        ['kode' => 'PL005', 'kbli' => '42207', 'judul' => 'Pembuatan/Pengeboran Sumur Air Tanah'],
                        ['kode' => 'PL006', 'kbli' => '43120', 'judul' => 'Pelaksanaan Pekerjaan Utilitas'],
                        ['kode' => 'PL007', 'kbli' => '43120', 'judul' => 'Survei Penyelidikan Lapangan'],
                        ['kode' => 'PL008', 'kbli' => '43902', 'judul' => 'Pemasangan Perancah (Steiger)'],
                    ],
                ],
                [
                    'code'  => 'KK',
                    'name'  => 'Klasifikasi Konstruksi Khusus',
                    'group' => 'Pekerjaan Konstruksi',
                    'items' => [
                        ['kode' => 'KK001', 'kbli' => '43901', 'judul' => 'Pondasi Konstruksi'],
                        ['kode' => 'KK002', 'kbli' => '42921', 'judul' => 'Konstruksi Reservoir Pembangkit Listrik Tenaga Air'],
                        ['kode' => 'KK003', 'kbli' => '42921', 'judul' => 'Konstruksi Intake, Control Gate, Penstock dan Outflow Pembangkit Listrik Tenaga Air'],
                        ['kode' => 'KK004', 'kbli' => '42922', 'judul' => 'Konstruksi Pelindung Pantai'],
                        ['kode' => 'KK005', 'kbli' => '43909', 'judul' => 'Pekerjaan Lapis Perkerasan Beton (Rigid Pavement)'],
                        ['kode' => 'KK006', 'kbli' => '43909', 'judul' => 'Pekerjaan Konstruksi Kedap Air, Minyak, dan Gas'],
                        ['kode' => 'KK007', 'kbli' => '43302', 'judul' => 'Pekerjaan Konstruksi Kedap Suara'],
                        ['kode' => 'KK008', 'kbli' => '43909', 'judul' => 'Perkerasan Aspal'],
                        ['kode' => 'KK009', 'kbli' => '43909', 'judul' => 'Perkerasan Berbutir'],
                        ['kode' => 'KK010', 'kbli' => '43909', 'judul' => 'Pengeboran dan Injeksi Semen Bertekanan (Drilling and Grouting)'],
                        ['kode' => 'KK011', 'kbli' => '43903', 'judul' => 'Pemasangan Rangka dan Atap/Roofcovering'],
                        ['kode' => 'KK012', 'kbli' => '43909', 'judul' => 'Pekerjaan Struktur Beton'],
                        ['kode' => 'KK013', 'kbli' => '43909', 'judul' => 'Konstruksi Struktur Beton Pascatarik (Post Tensioned)'],
                        ['kode' => 'KK014', 'kbli' => '42104', 'judul' => 'Konstruksi Terowongan'],
                        ['kode' => 'KK015', 'kbli' => '43909', 'judul' => 'Pekerjaan Konstruksi Tahan Api (Tanur, Anneling, Flare, atau Incenerator)'],
                        ['kode' => 'KK016', 'kbli' => '43904', 'judul' => 'Pemasangan Kerangka Baja'],
                    ],
                ],
                [
                    'code'  => 'KP',
                    'name'  => 'Klasifikasi Konstruksi Prapabrikasi',
                    'group' => 'Pekerjaan Konstruksi',
                    'items' => [
                        ['kode' => 'KP001', 'kbli' => '41020', 'judul' => 'Pekerjaan Konstruksi Prapabrikasi Bangunan Gedung'],
                        ['kode' => 'KP002', 'kbli' => '42930', 'judul' => 'Pekerjaan Konstruksi Prapabrikasi Bangunan Sipil'],
                    ],
                ],
                [
                    'code'  => 'PA',
                    'name'  => 'Klasifikasi Penyewaan Peralatan',
                    'group' => 'Pekerjaan Konstruksi',
                    'items' => [
                        ['kode' => 'PA001', 'kbli' => '43905', 'judul' => 'Penyewaan Peralatan Konstruksi'],
                    ],
                ],
                [
                    'code'  => 'IN',
                    'name'  => 'Klasifikasi Instalasi',
                    'group' => 'Pekerjaan Konstruksi',
                    'items' => [
                        ['kode' => 'IN001', 'kbli' => '43291', 'judul' => 'Instalasi Mekanikal'],
                        ['kode' => 'IN002', 'kbli' => '43212', 'judul' => 'Instalasi Telekomunikasi'],
                        ['kode' => 'IN003', 'kbli' => '43299', 'judul' => 'Instalasi Peralatan Infrastruktur Pertambangan dan Manufaktur'],
                        ['kode' => 'IN004', 'kbli' => '43223', 'judul' => 'Instalasi Minyak dan Gas'],
                        ['kode' => 'IN005', 'kbli' => '43214', 'judul' => 'Instalasi Konstruksi Navigasi Laut, Sungai, dan Udara'],
                        ['kode' => 'IN006', 'kbli' => '43213', 'judul' => 'Instalasi Elektronika'],
                        ['kode' => 'IN007', 'kbli' => '43221', 'judul' => 'Instalasi Saluran Air (Plambing)'],
                        ['kode' => 'IN008', 'kbli' => '43224', 'judul' => 'Instalasi Pendingin dan Ventilasi Udara (Badan Usaha)'],
                        ['kode' => 'IN009', 'kbli' => '43224', 'judul' => 'Instalasi Pendingin dan Ventilasi Udara (Usaha Orang Perseorangan)'],
                        ['kode' => 'IN010', 'kbli' => '43299', 'judul' => 'Instalasi Pengolahan Air untuk Pembangkit Listrik'],
                        ['kode' => 'IN011', 'kbli' => '43216', 'judul' => 'Instalasi Sinyal dan Rambu-rambu Jalan Raya'],
                        ['kode' => 'IN012', 'kbli' => '43215', 'judul' => 'Instalasi Sinyal dan Telekomunikasi Kereta Api'],
                        ['kode' => 'IN013', 'kbli' => '43222', 'judul' => 'Instalasi Pemanas dan Geotermal'],
                        ['kode' => 'IN014', 'kbli' => '43292', 'judul' => 'Instalasi Meteorologi, Klimatologi dan Geofisika'],
                    ],
                ],
                [
                    'code'  => 'PB',
                    'name'  => 'Klasifikasi Penyelesaian Bangunan',
                    'group' => 'Pekerjaan Konstruksi',
                    'items' => [
                        ['kode' => 'PB001', 'kbli' => '43301', 'judul' => 'Pengerjaan Pemasangan Kaca dan Aluminium (Badan Usaha)'],
                        ['kode' => 'PB002', 'kbli' => '43301', 'judul' => 'Pengerjaan Pemasangan Kaca dan Aluminium (Usaha Orang Perseorangan)'],
                        ['kode' => 'PB003', 'kbli' => '43302', 'judul' => 'Pengerjaan Lantai, Dinding, Peralatan Saniter dan Plafon'],
                        ['kode' => 'PB004', 'kbli' => '43304', 'judul' => 'Dekorasi Interior'],
                        ['kode' => 'PB005', 'kbli' => '43304', 'judul' => 'Pemasangan Ornamen dan Pekerjaan Seni (Badan Usaha)'],
                        ['kode' => 'PB006', 'kbli' => '43304', 'judul' => 'Pemasangan Ornamen dan Pekerjaan Seni (Usaha Orang Perseorangan)'],
                        ['kode' => 'PB007', 'kbli' => '43303', 'judul' => 'Pengecatan (Badan Usaha)'],
                        ['kode' => 'PB008', 'kbli' => '43303', 'judul' => 'Pengecatan (Usaha Orang Perseorangan)'],
                        ['kode' => 'PB009', 'kbli' => '43309', 'judul' => 'Pembersihan dan Perapihan Bangunan Gedung dan/atau Bangunan Sipil'],
                        ['kode' => 'PB010', 'kbli' => '43305', 'judul' => 'Pekerjaan Lanskap, Pertamanan, dan Penanaman Vegetasi'],
                        ['kode' => 'PB011', 'kbli' => '43909', 'judul' => 'Pemulihan Lahan Pekerjaan Konstruksi'],
                    ],
                ],
                [
                    'code'  => 'GT',
                    'name'  => 'Klasifikasi Bangunan Gedung Terintegrasi',
                    'group' => 'Pekerjaan Konstruksi Terintegrasi',
                    'items' => [
                        ['kode' => 'GT001', 'kbli' => '41011', 'judul' => 'Bangunan Gedung Hunian'],
                        ['kode' => 'GT002', 'kbli' => '41012', 'judul' => 'Konstruksi Gedung Hunian'],
                        ['kode' => 'GT003', 'kbli' => '41013', 'judul' => 'Konstruksi Gedung Industri'],
                        ['kode' => 'GT004', 'kbli' => '41014', 'judul' => 'Konstruksi Gedung Perbelanjaan'],
                        ['kode' => 'GT005', 'kbli' => '41015', 'judul' => 'Konstruksi Gedung Kesehatan'],
                        ['kode' => 'GT006', 'kbli' => '41016', 'judul' => 'Konstruksi Gedung Pendidikan'],
                        ['kode' => 'GT007', 'kbli' => '41017', 'judul' => 'Konstruksi Gedung Penginapan'],
                        ['kode' => 'GT008', 'kbli' => '41018', 'judul' => 'Konstruksi Gedung Tempat Hiburan dan Olahraga'],
                    ],
                ],
                [
                    'code'  => 'ST',
                    'name'  => 'Klasifikasi Bangunan Sipil Terintegrasi',
                    'group' => 'Pekerjaan Konstruksi Terintegrasi',
                    'items' => [
                        ['kode' => 'ST001', 'kbli' => '42102', 'judul' => 'Bangunan Sipil Jembatan, Jalan Layang, Fly Over, dan Underpass'],
                        ['kode' => 'ST002', 'kbli' => '42202', 'judul' => 'Konstruksi Bangunan Sipil Pengolahan Air Bersih'],
                        ['kode' => 'ST003', 'kbli' => '42204', 'judul' => 'Konstruksi Bangunan Sipil Elektrikal'],
                        ['kode' => 'ST004', 'kbli' => '42911', 'judul' => 'Konstruksi Bangunan Prasarana Sumber Daya Air'],
                        ['kode' => 'ST005', 'kbli' => '42912', 'judul' => 'Konstruksi Bangunan Pelabuhan Bukan Perikanan'],
                        ['kode' => 'ST006', 'kbli' => '42915', 'judul' => 'Konstruksi Bangunan Sipil Minyak dan Gas Bumi'],
                        ['kode' => 'ST007', 'kbli' => '42916', 'judul' => 'Konstruksi Bangunan Sipil Pertambangan'],
                        ['kode' => 'ST008', 'kbli' => '42917', 'judul' => 'Konstruksi Bangunan Sipil Panas Bumi'],
                        ['kode' => 'ST009', 'kbli' => '42918', 'judul' => 'Konstruksi Bangunan Sipil Fasilitas Olah Raga'],
                        ['kode' => 'ST010', 'kbli' => '42923', 'judul' => 'Konstruksi Bangunan Sipil Fasilitas Pengolahan Produk Kimia, Petrokimia, Farmasi, dan Industri Lainnya'],
                        ['kode' => 'ST011', 'kbli' => '42924', 'judul' => 'Konstruksi Bangunan Sipil Fasilitas Militer dan Peluncuran Satelit'],
                    ],
                ],
            ],

            'Non Jasa Konstruksi' => [
                [
                    'code'  => '1.01',
                    'name'  => 'Pengembangan Pertanian dan Perdesaan',
                    'group' => 'Berorientasi Bidang',
                    'items' => [
                        ['kode' => '1.01.01', 'judul' => 'Prasarana Sosial dan Pengembangan / Partisipasi Masyarakat'],
                        ['kode' => '1.01.02', 'judul' => 'Kredit dan Kelembagaan Pertanian'],
                        ['kode' => '1.01.03', 'judul' => 'Perkebunan dan Mekanisasi Pertanian'],
                        ['kode' => '1.01.04', 'judul' => 'Pembibitan'],
                        ['kode' => '1.01.05', 'judul' => 'Pengendalian Hama / Penyakit Tanaman'],
                        ['kode' => '1.01.06', 'judul' => 'Peternakan'],
                        ['kode' => '1.01.07', 'judul' => 'Kehutanan'],
                        ['kode' => '1.01.08', 'judul' => 'Perikanan dan Kelautan'],
                        ['kode' => '1.01.09', 'judul' => 'Tanaman Keras, Tanaman Pangan, dan Produk Tanaman Lain'],
                        ['kode' => '1.01.10', 'judul' => 'Konservasi dan Penghijauan'],
                        ['kode' => '1.01.99', 'judul' => 'Sub-bidang Pengembangan Pertanian dan Perdesaan Lainnya'],
                    ],
                ],
                [
                    'code'  => '1.02',
                    'name'  => 'Transportasi',
                    'group' => 'Berorientasi Bidang',
                    'items' => [
                        ['kode' => '1.02.01', 'judul' => 'Pengembangan Sarana Transportasi'],
                        ['kode' => '1.02.02', 'judul' => 'Legislasi/Peraturan Bidang Transportasi'],
                        ['kode' => '1.02.03', 'judul' => 'Usaha Jasa Angkutan'],
                        ['kode' => '1.02.04', 'judul' => 'Penyusunan Dokumen Analisis Dampak Lalu Lintas'],
                        ['kode' => '1.02.99', 'judul' => 'Sub-bidang Transportasi Lainnya'],
                    ],
                ],
                [
                    'code'  => '1.03',
                    'name'  => 'Telematika',
                    'group' => 'Berorientasi Bidang',
                    'items' => [
                        ['kode' => '1.03.01', 'judul' => 'Telekomunikasi Darat'],
                        ['kode' => '1.03.02', 'judul' => 'Telekomunikasi Satelit'],
                        ['kode' => '1.03.03', 'judul' => 'Perangkat Keras'],
                        ['kode' => '1.03.04', 'judul' => 'Konten'],
                        ['kode' => '1.03.05', 'judul' => 'Aplikasi / Perangkat Lunak'],
                        ['kode' => '1.03.99', 'judul' => 'Sub-bidang Telematika Lainnya'],
                    ],
                ],
                [
                    'code'  => '1.05',
                    'name'  => 'Perindustrian dan Perdagangan',
                    'group' => 'Berorientasi Bidang',
                    'items' => [
                        ['kode' => '1.05.01', 'judul' => 'Perindustrian'],
                        ['kode' => '1.05.02', 'judul' => 'Hasil-hasil Industri, Pola Perdagangan dan Pemasaran'],
                        ['kode' => '1.05.03', 'judul' => 'Agroindustri'],
                        ['kode' => '1.05.04', 'judul' => 'Industri Tekstil dan Barang Jadi dari Tekstil'],
                        ['kode' => '1.05.05', 'judul' => 'Industri Bahan Kimia'],
                        ['kode' => '1.05.06', 'judul' => 'Industri Karet dan Plastik'],
                        ['kode' => '1.05.07', 'judul' => 'Industri Kulit dan Barang Jadi dari Kulit'],
                        ['kode' => '1.05.08', 'judul' => 'Industri Mineral Non-Logam'],
                        ['kode' => '1.05.09', 'judul' => 'Industri Logam Dasar'],
                        ['kode' => '1.05.10', 'judul' => 'Produk Logam'],
                        ['kode' => '1.05.11', 'judul' => 'Mesin dan Perlengkapannya'],
                        ['kode' => '1.05.12', 'judul' => 'Mesin Listrik, Peralatan Listrik dan Elektronik, dan Perlengkapannya'],
                        ['kode' => '1.05.13', 'judul' => 'Industri Perkapalan'],
                        ['kode' => '1.05.99', 'judul' => 'Sub-bidang Perindustrian dan Perdagangan Lainnya'],
                    ],
                ],
                [
                    'code'  => '1.06',
                    'name'  => 'Pertambangan dan Energi',
                    'group' => 'Berorientasi Bidang',
                    'items' => [
                        ['kode' => '1.06.01', 'judul' => 'Ekonomi dan Konversi Energi'],
                        ['kode' => '1.06.02', 'judul' => 'Minyak dan Gas'],
                        ['kode' => '1.06.03', 'judul' => 'Batubara, Lignite dan Anthracite'],
                        ['kode' => '1.06.04', 'judul' => 'Ekonomi Pemasaran dan Eksplorasi Mineral'],
                        ['kode' => '1.06.05', 'judul' => 'Teknologi Mineral'],
                        ['kode' => '1.06.06', 'judul' => 'Komoditi dan Eksploitasi Mineral'],
                        ['kode' => '1.06.99', 'judul' => 'Sub-bidang Pertambangan dan Energi Lainnya'],
                    ],
                ],
                [
                    'code'  => '1.07',
                    'name'  => 'Keuangan',
                    'group' => 'Berorientasi Bidang',
                    'items' => [
                        ['kode' => '1.07.01', 'judul' => 'Bank Sentral'],
                        ['kode' => '1.07.02', 'judul' => 'Bank Komersial'],
                        ['kode' => '1.07.03', 'judul' => 'Bank Pembangunan'],
                        ['kode' => '1.07.04', 'judul' => 'Bank Dagang'],
                        ['kode' => '1.07.05', 'judul' => 'Pasar Uang'],
                        ['kode' => '1.07.06', 'judul' => 'Manajemen Pasar Modal dan Bursa Efek'],
                        ['kode' => '1.07.07', 'judul' => 'Manajemen Lembaga Keuangan Non-Bank'],
                        ['kode' => '1.07.08', 'judul' => 'Pembelanjaan Sektor Pemerintah'],
                        ['kode' => '1.07.09', 'judul' => 'Manajemen Keuangan Perusahaan'],
                        ['kode' => '1.07.10', 'judul' => 'Manajemen Investasi dan Portofolio'],
                        ['kode' => '1.07.11', 'judul' => 'Pengawasan dan Regulasi Sektor Keuangan'],
                        ['kode' => '1.07.99', 'judul' => 'Sub-bidang Keuangan Lainnya'],
                    ],
                ],
                [
                    'code'  => '1.08',
                    'name'  => 'Pendidikan',
                    'group' => 'Berorientasi Bidang',
                    'items' => [
                        ['kode' => '1.08.01', 'judul' => 'Sistem dan Evaluasi Pendidikan'],
                        ['kode' => '1.08.02', 'judul' => 'Organisasi / Administrasi Sekolah'],
                        ['kode' => '1.08.03', 'judul' => 'Pengembangan Kurikulum dan Metodologi Pendidikan'],
                        ['kode' => '1.08.04', 'judul' => 'Bahan, Media dan Teknologi Pendidikan'],
                        ['kode' => '1.08.99', 'judul' => 'Sub-bidang Pendidikan Lainnya'],
                    ],
                ],
                [
                    'code'  => '1.09',
                    'name'  => 'Kesehatan',
                    'group' => 'Berorientasi Bidang',
                    'items' => [
                        ['kode' => '1.09.01', 'judul' => 'Sistem / Organisasi Kesehatan'],
                        ['kode' => '1.09.02', 'judul' => 'Pelayanan Medik, Kesehatan Kerja, Nutrisi dan Farmasi'],
                        ['kode' => '1.09.03', 'judul' => 'Pengembangan Tenaga Medis'],
                        ['kode' => '1.09.04', 'judul' => 'Kesehatan Masyarakat dan Penelitian Kesehatan'],
                        ['kode' => '1.09.99', 'judul' => 'Sub-bidang Kesehatan Lainnya'],
                    ],
                ],
                [
                    'code'  => '1.10',
                    'name'  => 'Kependudukan',
                    'group' => 'Berorientasi Bidang',
                    'items' => [
                        ['kode' => '1.10.01', 'judul' => 'Program Kependudukan dan Program Pengembangan Peran Wanita'],
                        ['kode' => '1.10.02', 'judul' => 'Organisasi Program Kependudukan'],
                        ['kode' => '1.10.03', 'judul' => 'Sistem Pelayanan Keluarga Berencana'],
                        ['kode' => '1.10.04', 'judul' => 'Tenaga Medis Pelayanan Keluarga Berencana'],
                        ['kode' => '1.10.05', 'judul' => 'Penyuluhan, Pendidikan dan Komunikasi'],
                        ['kode' => '1.10.06', 'judul' => 'Pemantauan, Evaluasi dan Penelitian'],
                        ['kode' => '1.10.99', 'judul' => 'Sub-bidang Kependudukan Lainnya'],
                    ],
                ],
                [
                    'code'  => '1.11',
                    'name'  => 'Rekayasa Industri',
                    'group' => 'Berorientasi Bidang',
                    'items' => [
                        ['kode' => '1.11.01', 'judul' => 'Rekayasa Industri Transportasi'],
                        ['kode' => '1.11.02', 'judul' => 'Rekayasa Industri Telekomunikasi'],
                        ['kode' => '1.11.03', 'judul' => 'Rekayasa Industri Teknologi Informasi'],
                        ['kode' => '1.11.04', 'judul' => 'Rekayasa Industri Mekanik'],
                        ['kode' => '1.11.05', 'judul' => 'Rekayasa Industri Pengolahan'],
                        ['kode' => '1.11.06', 'judul' => 'Rekayasa Industri Bioteknologi'],
                        ['kode' => '1.11.99', 'judul' => 'Sub-bidang Rekayasa Lainnya'],
                    ],
                ],
                [
                    'code'  => '1.SS',
                    'name'  => 'Jasa Survey',
                    'group' => 'Berorientasi Layanan',
                    'items' => [
                        ['kode' => '1.SS.01', 'judul' => 'Survey Teristris'],
                        ['kode' => '1.SS.02', 'judul' => 'Penginderaan Jauh / Fotogrametri'],
                        ['kode' => '1.SS.03', 'judul' => 'Survey Hidrografi / Batimetri'],
                        ['kode' => '1.SS.04', 'judul' => 'Sistem Informasi Geografi'],
                        ['kode' => '1.SS.05', 'judul' => 'Survey Registrasi Kepemilikan Tanah / Kadastral'],
                        ['kode' => '1.SS.06', 'judul' => 'Survey Geologi dan Geofisika'],
                        ['kode' => '1.SS.07', 'judul' => 'Survey Pertanian'],
                        ['kode' => '1.SS.08', 'judul' => 'Jasa Survey Non Seismik'],
                        ['kode' => '1.SS.09', 'judul' => 'Jasa Survey Geologi dan Geofisika (Non Seismik)'],
                    ],
                ],
                [
                    'code'  => '1.SI',
                    'name'  => 'Jasa Studi, Penelitian & Bantuan Teknik',
                    'group' => 'Berorientasi Layanan',
                    'items' => [
                        ['kode' => '1.SI.01', 'judul' => 'Studi Makro'],
                        ['kode' => '1.SI.02', 'judul' => 'Studi Kelayakan & Studi Mikro Lainnya'],
                        ['kode' => '1.SI.03', 'judul' => 'Studi Perencanaan Umum'],
                        ['kode' => '1.SI.04', 'judul' => 'Jasa Penelitian'],
                        ['kode' => '1.SI.05', 'judul' => 'Jasa Bantuan Teknik'],
                        ['kode' => '1.SI.06', 'judul' => 'Jasa Penelitian dan Pengembangan Minyak dan Gas Bumi'],
                    ],
                ],
                [
                    'code'  => '1.MS',
                    'name'  => 'Jasa Konsultansi Manajemen',
                    'group' => 'Berorientasi Layanan',
                    'items' => [
                        ['kode' => '1.MS.01', 'judul' => 'Perencanaan Sistem Akuntansi'],
                        ['kode' => '1.MS.02', 'judul' => 'Pelatihan dan Pengembangan SDM'],
                        ['kode' => '1.MS.03', 'judul' => 'Konsultasi Manajemen Fungsional'],
                        ['kode' => '1.MS.04', 'judul' => 'Konsultasi Hukum Bisnis'],
                    ],
                ],
                [
                    'code'  => '1.SC',
                    'name'  => 'Jasa Khusus',
                    'group' => 'Berorientasi Layanan',
                    'items' => [
                        ['kode' => '1.SC.01', 'judul' => 'Jasa Teknologi dan Sistem Informasi'],
                        ['kode' => '1.SC.02', 'judul' => 'Jasa Penilai / Appraisal / Valuer'],
                        ['kode' => '1.SC.03', 'judul' => 'Jasa Surveyor Independen'],
                        ['kode' => '1.SC.04', 'judul' => 'Jasa Sertifikasi'],
                        ['kode' => '1.SC.05', 'judul' => 'Jasa Inspeksi Teknik'],
                        ['kode' => '1.SC.06', 'judul' => 'Jasa Kehumasan'],
                    ],
                ],
                [
                    'code'  => '4.01',
                    'name'  => 'Jasa Konsultansi Destinasi Pariwisata',
                    'group' => 'Orientasi Bidang Kepariwisataan',
                    'items' => [
                        ['kode' => '4.01.01', 'judul' => 'Pemberdayaan Masyarakat'],
                        ['kode' => '4.01.02', 'judul' => 'Pembangunan Daya Tarik Wisata'],
                        ['kode' => '4.01.03', 'judul' => 'Pembangunan Pra Sarana'],
                        ['kode' => '4.01.04', 'judul' => 'Penyediaan & Pembangunan Fasilitas / Sarana Pariwisata'],
                    ],
                ],
                [
                    'code'  => '4.02',
                    'name'  => 'Jasa Konsultansi Industri Pariwisata',
                    'group' => 'Orientasi Bidang Kepariwisataan',
                    'items' => [
                        ['kode' => '4.02.01', 'judul' => 'Usaha Jasa Pengelolaan Daya Tarik Wisata'],
                        ['kode' => '4.02.02', 'judul' => 'Usaha Jasa Pengelolaan Pelayanan Wisata'],
                        ['kode' => '4.02.03', 'judul' => 'Usaha Jasa Pengelolaan Kawasan Pariwisata'],
                        ['kode' => '4.02.04', 'judul' => 'Usaha Jasa Pengelolaan dan Penyediaan Fasilitas Wisata'],
                        ['kode' => '4.02.05', 'judul' => 'Usaha Jasa Pengelolaan dan Penyelenggaraan Pertemuan, Perjalanan Insentif, Konferensi dan Pameran (MICE)'],
                        ['kode' => '4.02.06', 'judul' => 'Usaha Jasa Pengelolaan dan Pelayanan Informasi'],
                        ['kode' => '4.02.07', 'judul' => 'Usaha Jasa Pengelolaan Wisata Tirta'],
                    ],
                ],
                [
                    'code'  => '4.03',
                    'name'  => 'Jasa Konsultansi Pemasaran Pariwisata',
                    'group' => 'Orientasi Bidang Kepariwisataan',
                    'items' => [
                        ['kode' => '4.03.01', 'judul' => 'Jasa Konsultansi Pemasaran Pariwisata'],
                    ],
                ],
                [
                    'code'  => '4.04',
                    'name'  => 'Jasa Konsultansi Kelembagaan Kepariwisataan',
                    'group' => 'Orientasi Bidang Kepariwisataan',
                    'items' => [
                        ['kode' => '4.04.01', 'judul' => 'Pengembangan Sumber Daya Manusia'],
                        ['kode' => '4.04.02', 'judul' => 'Pengembangan Pranata Kelembagaan Organisasi'],
                    ],
                ],
                [
                    'code'  => '4.SP',
                    'name'  => 'Jasa Konsultansi Penelitian Kepariwisataan',
                    'group' => 'Orientasi Layanan Kepariwisataan',
                    'items' => [
                        ['kode' => '4.SP.01', 'judul' => 'Jasa Survey dan Investigasi'],
                        ['kode' => '4.SP.02', 'judul' => 'Jasa Studi & Analisa Sosial, Kultural dan Aspek Legal'],
                        ['kode' => '4.SP.03', 'judul' => 'Jasa Studi & Analisa Lingkungan'],
                        ['kode' => '4.SP.04', 'judul' => 'Jasa Studi & Analisa Keekonomian'],
                        ['kode' => '4.SP.05', 'judul' => 'Jasa Penilaian (Appraisal)'],
                    ],
                ],
                [
                    'code'  => '4.SR',
                    'name'  => 'Jasa Konsultansi Perencanaan Kepariwisataan',
                    'group' => 'Orientasi Layanan Kepariwisataan',
                    'items' => [
                        ['kode' => '4.SR.01', 'judul' => 'Jasa Perencanaan Umum & Konsultansi Pembangunan / Pengembangan'],
                        ['kode' => '4.SR.02', 'judul' => 'Jasa Rancang Bangun dan Bantuan Teknik'],
                        ['kode' => '4.SR.03', 'judul' => 'Jasa Perencanaan Sistem Akuntansi dan Keuangan'],
                        ['kode' => '4.SR.04', 'judul' => 'Jasa Perencanaan Informasi Teknologi'],
                    ],
                ],
                [
                    'code'  => '4.SK',
                    'name'  => 'Jasa Konsultansi Studi Kelayakan Kepariwisataan',
                    'group' => 'Orientasi Layanan Kepariwisataan',
                    'items' => [
                        ['kode' => '4.SK.01', 'judul' => 'Jasa Konsultansi Studi Kelayakan Kepariwisataan'],
                    ],
                ],
                [
                    'code'  => '4.KM',
                    'name'  => 'Jasa Konsultansi Pengelolaan Kepariwisataan',
                    'group' => 'Orientasi Layanan Kepariwisataan',
                    'items' => [
                        ['kode' => '4.KM.01', 'judul' => 'Jasa Konsultansi Manajemen Fungsional & Pemeliharaan'],
                        ['kode' => '4.KM.02', 'judul' => 'Jasa Konsultansi Manajemen Keuangan & Akuntansi'],
                        ['kode' => '4.KM.03', 'judul' => 'Jasa Monitoring, Supervisi & Evaluasi'],
                    ],
                ],
            ],
        ];
    }

    /**
     * Daftar flat dikelompokkan berdasarkan jenis ('Jasa Konstruksi' & 'Non Jasa Konstruksi').
     */
    public static function getCatalog(): array
    {
        $out = [
            'Jasa Konstruksi'     => [],
            'Non Jasa Konstruksi' => [],
        ];
        foreach (self::getHierarchy() as $jenis => $sectors) {
            foreach ($sectors as $sec) {
                foreach ($sec['items'] as $item) {
                    $out[$jenis][] = [
                        'kode'        => $item['kode'],
                        'kbli'        => $item['kbli'] ?? '',
                        'judul'       => $item['judul'],
                        'sector_code' => $sec['code'],
                        'sector_name' => $sec['name'],
                        'group'       => $sec['group'],
                    ];
                }
            }
        }
        return $out;
    }

    /**
     * Cari entri katalog berdasarkan kode subklasifikasi / subbidang.
     */
    public static function findByKode(string $kode): ?array
    {
        $needle = strtoupper(trim($kode));
        if ($needle === '') {
            return null;
        }
        foreach (self::getHierarchy() as $jenis => $sectors) {
            foreach ($sectors as $sec) {
                foreach ($sec['items'] as $item) {
                    if (strtoupper($item['kode']) === $needle) {
                        return [
                            'jenis_sbu'   => $jenis,
                            'kode_kbli'   => $item['kode'],
                            'kbli'        => $item['kbli'] ?? '',
                            'judul_kbli'  => $item['judul'],
                            'sector_code' => $sec['code'],
                            'sector_name' => $sec['name'],
                            'group'       => $sec['group'],
                        ];
                    }
                }
            }
        }
        return null;
    }

    /**
     * Tentukan Sektor (JK) atau Bidang/Layanan (NJK) dari kode subklasifikasi / subbidang.
     */
    public static function resolveSector(string $kode, string $jenisSbu = ''): array
    {
        $found = self::findByKode($kode);
        if ($found !== null) {
            return [
                'code'  => $found['sector_code'],
                'name'  => $found['sector_name'],
                'label' => $found['sector_name'],
                'jenis' => $found['jenis_sbu'],
            ];
        }

        $u = strtoupper(trim($kode));
        foreach (self::getHierarchy() as $jenis => $sectors) {
            foreach ($sectors as $sec) {
                $prefix = strtoupper($sec['code']);
                if (str_starts_with($u, $prefix)) {
                    return [
                        'code'  => $sec['code'],
                        'name'  => $sec['name'],
                        'label' => $sec['name'],
                        'jenis' => $jenis,
                    ];
                }
            }
        }

        $isNjk = ($jenisSbu === 'Non Jasa Konstruksi' || $jenisSbu === 'Jasa Non Konstruksi' || (bool) preg_match('/^[0-9]/', $u));
        return [
            'code'  => $isNjk ? 'NJK-LAIN' : 'JK-LAIN',
            'name'  => $isNjk ? 'Bidang / Layanan Lainnya' : 'Sektor Lainnya',
            'label' => $isNjk ? 'Bidang / Layanan Lainnya' : 'Sektor Lainnya',
            'jenis' => $isNjk ? 'Non Jasa Konstruksi' : 'Jasa Konstruksi',
        ];
    }
}
