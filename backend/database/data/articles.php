<?php

/*
| Artikel Edukasi Usada Bali tiga lapis: literatur tradisional, rujukan ilmiah, catatan keamanan.
| Lapisan tradisional berupa RINGKASAN AWAL yang wajib divalidasi bersama narasumber/balian
| (dengan persetujuan dan atribusi) sebelum dianggap final.
*/

$validasi = 'Ringkasan awal tim — menunggu validasi narasumber/balian.';

return [
    [
        'herb' => 'kunyit', 'category' => 'Rimpang', 'title' => 'Kunyit (Kunir): rimpang emas dalam loloh dan boreh',
        'summary' => 'Kunyit dipakai luas dalam loloh dan boreh Bali. Kenali dasar tradisional, bukti ilmiah, dan catatan keamanannya.',
        'traditional_text' => "Dalam tradisi Usada Bali, kunir termasuk tanaman yang sering disebut dalam ramuan untuk menjaga kesehatan perut dan menghangatkan badan. Kunir lazim diolah menjadi loloh bersama asam, serta menjadi bagian dari boreh.\n\nCatatan: kutipan dan terjemahan Lontar Taru Pramana dilengkapi bersama narasumber.",
        'traditional_source' => 'Lontar Taru Pramana — '.$validasi,
        'scientific_text' => 'Rimpang kunyit mengandung kurkuminoid. Penelitian laboratorium dan sebagian uji klinik mengkaji efek antiinflamasi dan antioksidan, namun hasil pada manusia masih beragam dan bergantung pada bentuk sediaan.',
        'scientific_refs' => ['NCCIH. Turmeric — Herbs at a Glance', 'WHO Monographs on Selected Medicinal Plants Vol. 1 — Rhizoma Curcumae Longae', 'Kemenkes RI. Materia Medika Indonesia'],
        'safety_text' => 'Hati-hati bila memakai obat pengencer darah atau obat diabetes, saat hamil (dalam jumlah suplemen), dan pada gangguan hati. Jumlah lazim dalam makanan umumnya tidak bermasalah.',
    ],
    [
        'herb' => 'temulawak', 'category' => 'Rimpang', 'title' => 'Temulawak: kerabat kunyit untuk nafsu makan',
        'summary' => 'Temulawak dikenal sebagai jamu penambah nafsu makan. Simak dasar dan batasan buktinya.',
        'traditional_text' => 'Temulawak dipakai dalam ramuan jamu untuk menjaga nafsu makan dan kebugaran. Penyebutannya dalam lontar dilengkapi bersama narasumber.',
        'traditional_source' => 'Lontar Taru Pramana — '.$validasi,
        'scientific_text' => 'Temulawak mengandung kurkuminoid dan xanthorrhizol. Sebagian besar bukti berasal dari penelitian praklinik; uji klinik pada manusia masih terbatas.',
        'scientific_refs' => ['Kemenkes RI. Materia Medika Indonesia', 'Farmakope Herbal Indonesia'],
        'safety_text' => 'Data interaksi spesifik terbatas. Karena mengandung kurkuminoid, berhati-hatilah bila memakai obat pengencer darah. Tidak dianjurkan pada gangguan saluran empedu tanpa saran tenaga kesehatan.',
    ],
    [
        'herb' => 'jahe', 'category' => 'Rimpang', 'title' => 'Jahe: penghangat badan yang akrab di dapur Bali',
        'summary' => 'Jahe hadir dalam boreh, minyak usada, dan minuman hangat. Kenali manfaat dan kehati-hatiannya.',
        'traditional_text' => 'Jahe digunakan dalam boreh dan minyak gosok untuk menghangatkan tubuh serta dalam minuman untuk meredakan masuk angin. Penyebutannya dalam lontar dilengkapi bersama narasumber.',
        'traditional_source' => 'Lontar Taru Pramana — '.$validasi,
        'scientific_text' => 'Beberapa uji klinik menunjukkan jahe dapat membantu meredakan mual, termasuk mual pada kehamilan, dengan bukti yang masih berkembang.',
        'scientific_refs' => ['NCCIH. Ginger — Herbs at a Glance', 'MedlinePlus. Ginger'],
        'safety_text' => 'Hati-hati bila memakai obat pengencer darah atau obat diabetes. Penggunaan saat hamil sebaiknya dikonsultasikan dengan tenaga kesehatan.',
    ],
    [
        'herb' => 'sambiloto', 'category' => 'Herba', 'title' => 'Sambiloto: pahit yang perlu dipahami',
        'summary' => 'Sambiloto terkenal pahit dan banyak diteliti. Ada kondisi yang sebaiknya menghindarinya.',
        'traditional_text' => 'Sambiloto dikenal sebagai ramuan pahit dalam pengobatan tradisional Nusantara. Penyebutannya dalam lontar dilengkapi bersama narasumber.',
        'traditional_source' => 'Lontar Taru Pramana — '.$validasi,
        'scientific_text' => 'Sambiloto mengandung andrografolid. Beberapa uji klinik mengkaji perannya pada gejala infeksi saluran napas atas.',
        'scientific_refs' => ['NCCIH. Andrographis — Herbs at a Glance', 'MedlinePlus. Andrographis'],
        'safety_text' => 'Hindari saat hamil. Hati-hati bila memakai obat pengencer darah, obat darah tinggi, atau obat diabetes.',
    ],
    [
        'herb' => 'mengkudu', 'category' => 'Buah', 'title' => 'Mengkudu (Tibah): populer, tetapi tidak untuk semua orang',
        'summary' => 'Mengkudu banyak dijual sebagai jus. Kenali kondisi yang sebaiknya menghindarinya.',
        'traditional_text' => 'Tibah dikenal dalam pengobatan tradisional Bali. Penyebutannya dalam lontar dilengkapi bersama narasumber.',
        'traditional_source' => 'Lontar Taru Pramana — '.$validasi,
        'scientific_text' => 'Bukti klinik manfaat mengkudu pada manusia masih terbatas.',
        'scientific_refs' => ['MedlinePlus. Noni', 'NCCIH. Noni — Herbs at a Glance'],
        'safety_text' => 'Hindari pada gangguan ginjal (kandungan kalium tinggi), gangguan hati, dan kehamilan.',
    ],
    [
        'herb' => 'sereh', 'category' => 'Daun & batang', 'title' => 'Sereh: aroma segar dalam minyak usada',
        'summary' => 'Sereh dipakai sebagai bumbu dan bahan minyak gosok. Ada catatan penting bagi ibu hamil.',
        'traditional_text' => 'Sereh digunakan dalam minyak usada dan ramuan penghangat. Penyebutannya dalam lontar dilengkapi bersama narasumber.',
        'traditional_source' => 'Lontar Taru Pramana — '.$validasi,
        'scientific_text' => 'Minyak atsiri sereh mengandung sitral. Bukti klinik pada manusia masih terbatas.',
        'scientific_refs' => ['MedlinePlus. Lemongrass'],
        'safety_text' => 'Hindari diminum dalam jumlah obat saat hamil. Pemakaian luar dapat menimbulkan iritasi pada kulit sensitif.',
    ],
    [
        'herb' => 'cemcem', 'category' => 'Daun', 'title' => 'Daun Cemcem: loloh khas Penglipuran',
        'summary' => 'Loloh cemcem adalah minuman tradisional Bali. Data keamanannya masih dikumpulkan.',
        'traditional_text' => 'Loloh cemcem dibuat dari daun cemcem (kloncing) dan dikenal sebagai minuman penyegar khas Bali, terutama di Bangli. Penyebutannya dalam lontar dilengkapi bersama narasumber.',
        'traditional_source' => 'Lontar Taru Pramana — '.$validasi,
        'scientific_text' => 'Penelitian awal mengkaji aktivitas antioksidan ekstrak daun Spondias pinnata; bukti klinik belum tersedia.',
        'scientific_refs' => ['Kajian praklinik Spondias pinnata (perlu dilengkapi)'],
        'safety_text' => 'Belum ada data keamanan untuk kondisi khusus di basis pengetahuan kami. Konsultasikan dengan praktisi bila Anda hamil, menyusui, atau minum obat rutin.',
    ],
    [
        'herb' => 'kencur', 'category' => 'Rimpang', 'title' => 'Kencur (Cekuh): bahan boreh dan beras kencur',
        'summary' => 'Kencur dipakai dalam boreh dan minuman beras kencur. Data keamanannya masih terbatas.',
        'traditional_text' => 'Cekuh menjadi bahan utama boreh dan ramuan penghangat. Penyebutannya dalam lontar dilengkapi bersama narasumber.',
        'traditional_source' => 'Lontar Taru Pramana — '.$validasi,
        'scientific_text' => 'Rimpang kencur mengandung etil p-metoksisinamat. Bukti klinik pada manusia masih terbatas.',
        'scientific_refs' => ['Kemenkes RI. Materia Medika Indonesia'],
        'safety_text' => 'Belum ada data keamanan untuk kondisi khusus di basis pengetahuan kami.',
    ],
    [
        'herb' => 'pegagan', 'category' => 'Daun', 'title' => 'Pegagan (Piduh): daun penyejuk yang perlu bijak dipakai',
        'summary' => 'Pegagan atau piduh dikenal dalam tradisi Usada Bali untuk pemeliharaan kesehatan. Simak temuan penelitian dan batas keamanannya.',
        'traditional_text' => "Dalam tradisi Usada Bali, daun piduh kerap diramu sebagai loloh atau bahan pendingin tubuh serta perawatan kulit luar.\n\nCatatan: kutipan dan terjemahan Lontar Taru Pramana dilengkapi bersama narasumber.",
        'traditional_source' => 'Lontar Taru Pramana — '.$validasi,
        'scientific_text' => 'Daun pegagan mengandung triterpenoid seperti asiatikosida. Sejumlah studi praklinik dan uji klinik terbatas meneliti perannya pada sirkulasi vena dan penyembuhan luka kulit, namun bukti manfaat untuk kondisi lain masih terbatas.',
        'scientific_refs' => ['MedlinePlus. Gotu Kola', 'WHO Monographs on Selected Medicinal Plants Vol. 1 — Herba Centellae', 'Kemenkes RI. Materia Medika Indonesia'],
        'safety_text' => 'Terdapat laporan gangguan hati pada penggunaan produk pegagan jangka panjang atau dosis tinggi. Hindari bila memiliki riwayat gangguan hati, serta konsultasikan dengan tenaga kesehatan jika sedang hamil, menyusui, atau minum obat rutin.',
    ],
    [
        'herb' => 'kayu-manis', 'category' => 'Kulit batang', 'title' => 'Kayu Manis: rempah hangat dalam boreh dan seduhan',
        'summary' => 'Kayu manis hadir dalam ramuan penghangat dan minuman tradisional. Perhatikan perbedaan jenis dan catatan keamanannya untuk hati.',
        'traditional_text' => "Kulit batang kayu manis digunakan bersama jahe dan cengkeh dalam boreh maupun seduhan rempah untuk memberi rasa hangat dan nyaman di perut.\n\nCatatan: kutipan dan terjemahan Lontar Taru Pramana dilengkapi bersama narasumber.",
        'traditional_source' => 'Lontar Taru Pramana — '.$validasi,
        'scientific_text' => 'Kayu manis mengandung sinamaldehida dan polifenol. Beberapa penelitian mengkaji pengaruhnya terhadap kadar gula darah, namun hasil uji klinik pada manusia masih beragam dan bergantung pada jenis serta sediaannya.',
        'scientific_refs' => ['NCCIH. Cinnamon — Herbs at a Glance', 'MedlinePlus. Cassia Cinnamon', 'Kemenkes RI. Materia Medika Indonesia'],
        'safety_text' => 'Kayu manis jenis kasia (Cinnamomum burmanni/cassia) mengandung kumarin yang dapat membebani hati bila dikonsumsi dalam jumlah suplemen jangka panjang. Berhati-hatilah juga bila memakai obat diabetes karena dapat menambah efek penurunan gula darah. Konsultasikan dengan tenaga kesehatan sebelum pemakaian rutin.',
    ],
    [
        'herb' => 'kelor', 'category' => 'Daun', 'title' => 'Kelor: daun bergizi dalam pangan dan jamu Bali',
        'summary' => 'Daun kelor akrab sebagai sayuran sekaligus bahan ramuan tradisional. Pahami batas bukti ilmiah dan bagian tanaman yang perlu diwaspadai.',
        'traditional_text' => "Di Bali, daun kelor lazim diolah menjadi sayur bening maupun ramuan sederhana untuk menjaga kebugaran dan membantu pemulihan tenaga.\n\nCatatan: kutipan dan terjemahan Lontar Taru Pramana dilengkapi bersama narasumber.",
        'traditional_source' => 'Lontar Taru Pramana — '.$validasi,
        'scientific_text' => 'Daun kelor kaya senyawa antioksidan dan zat gizi mikro. Kajian laboratorium dan beberapa uji awal meneliti potensinya pada metabolisme gula dan lemak, tetapi bukti klinik skala besar pada manusia masih terbatas.',
        'scientific_refs' => ['MedlinePlus. Moringa', 'Kemenkes RI. Materia Medika Indonesia'],
        'safety_text' => 'Daun kelor dalam jumlah pangan umumnya ditoleransi baik, namun bagian akar, kulit batang, dan bunga kemungkinan tidak aman selama kehamilan. Hati-hati bila memakai obat diabetes atau obat darah tinggi karena dapat menurunkan gula darah dan tekanan darah. Konsultasikan dengan tenaga kesehatan sebelum memakai bentuk ekstrak pekat.',
    ],
    [
        'herb' => 'bawang-putih', 'category' => 'Umbi', 'title' => 'Bawang Putih (Kesuna): bumbu dapur dan bahan ramuan',
        'summary' => 'Kesuna digunakan luas di dapur Bali maupun ramuan tradisional. Ketahui interaksinya dengan obat pengencer darah.',
        'traditional_text' => "Dalam tradisi Usada Bali, kesuna sering dipadukan dengan jangu atau rempah lain dalam ramuan luar maupun racikan tradisional untuk membantu menghangatkan tubuh.\n\nCatatan: kutipan dan terjemahan Lontar Taru Pramana dilengkapi bersama narasumber.",
        'traditional_source' => 'Lontar Taru Pramana — '.$validasi,
        'scientific_text' => 'Umbi bawang putih mengandung alisin dan senyawa organosulfur. Sejumlah penelitian klinik mengkaji perannya terhadap profil lipid dan tekanan darah ringan, meskipun hasilnya bervariasi antar studi dan sediaan.',
        'scientific_refs' => ['NCCIH. Garlic — Herbs at a Glance', 'WHO Monographs on Selected Medicinal Plants Vol. 1 — Bulbus Allii Sativi'],
        'safety_text' => 'Dalam jumlah bumbu makanan umumnya aman, tetapi sediaan suplemen atau konsumsi pekat dapat meningkatkan risiko perdarahan dan berinteraksi dengan obat pengencer darah seperti warfarin. Hentikan suplemen sebelum tindakan operasi dan konsultasikan dengan tenaga kesehatan bila Anda minum obat rutin.',
    ],
    [
        'herb' => 'asam-jawa', 'category' => 'Buah', 'title' => 'Asam Jawa (Celagi): penyeimbang rasa dalam kunyit asam dan loloh',
        'summary' => 'Asam jawa menjadi pasangan utama kunyit dan daun cemcem dalam jamu tradisional Bali. Data keamanan khususnya masih terbatas.',
        'traditional_text' => "Buah celagi berperan penting memberi rasa asam segar dalam jamu kunyit asam dan berbagai loloh Bali, sekaligus membantu menyamarkan rasa pahit atau getir bahan lain.\n\nCatatan: kutipan dan terjemahan Lontar Taru Pramana dilengkapi bersama narasumber.",
        'traditional_source' => 'Lontar Taru Pramana — '.$validasi,
        'scientific_text' => 'Daging buah asam jawa mengandung asam organik (terutama asam tartarat), polifenol, dan serat larut. Kajian ilmiah umumnya menyoroti sifat antioksidan serta peran ringannya pada pencernaan, sementara bukti klinik spesifik masih terbatas.',
        'scientific_refs' => ['Kemenkes RI. Materia Medika Indonesia', 'Farmakope Herbal Indonesia'],
        'safety_text' => 'Umumnya aman dalam takaran pangan dan minuman tradisional, namun data keamanan terstruktur untuk kondisi khusus (seperti kehamilan dosis tinggi atau interaksi obat rutin) masih belum lengkap di basis pengetahuan kami. Konsultasikan dengan tenaga kesehatan bila Anda memiliki kondisi medis tertentu atau mengonsumsi obat rutin.',
    ],
];
