<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Baris Bahasa untuk Validasi (Bahasa Indonesia)
    |--------------------------------------------------------------------------
    */

    'accepted' => 'Isian :attribute harus diterima.',
    'accepted_if' => 'Isian :attribute harus diterima ketika :other bernilai :value.',
    'active_url' => 'Isian :attribute bukan URL yang valid.',
    'after' => 'Isian :attribute harus berupa tanggal setelah :date.',
    'after_or_equal' => 'Isian :attribute harus berupa tanggal setelah atau sama dengan :date.',
    'alpha' => 'Isian :attribute hanya boleh berisi huruf.',
    'alpha_dash' => 'Isian :attribute hanya boleh berisi huruf, angka, setrip, dan garis bawah.',
    'alpha_num' => 'Isian :attribute hanya boleh berisi huruf dan angka.',
    'array' => 'Isian :attribute harus berupa sebuah array.',
    'before' => 'Isian :attribute harus berupa tanggal sebelum :date.',
    'before_or_equal' => 'Isian :attribute harus berupa tanggal sebelum atau sama dengan :date.',
    'between' => [
        'array' => 'Isian :attribute harus memiliki :min sampai :max anggota.',
        'file' => 'Isian :attribute harus berukuran antara :min sampai :max kilobita.',
        'numeric' => 'Isian :attribute harus bernilai antara :min sampai :max.',
        'string' => 'Isian :attribute harus berisi antara :min sampai :max karakter.',
    ],
    'boolean' => 'Isian :attribute harus bernilai true atau false.',
    'confirmed' => 'Konfirmasi :attribute tidak cocok.',
    'date' => 'Isian :attribute bukan tanggal yang valid.',
    'date_equals' => 'Isian :attribute harus berupa tanggal yang sama dengan :date.',
    'date_format' => 'Isian :attribute tidak cocok dengan format :format.',
    'decimal' => 'Isian :attribute harus memiliki :decimal tempat desimal.',
    'declined' => 'Isian :attribute harus ditolak.',
    'different' => 'Isian :attribute dan :other harus berbeda.',
    'digits' => 'Isian :attribute harus terdiri dari :digits digit angka.',
    'digits_between' => 'Isian :attribute harus berukuran antara :min sampai :max digit.',
    'dimensions' => 'Bidang :attribute memiliki dimensi gambar yang tidak valid.',
    'distinct' => 'Isian :attribute memiliki nilai yang duplikat.',
    'email' => 'Isian :attribute harus berupa alamat surel (email) yang valid.',
    'ends_with' => 'Isian :attribute harus diakhiri dengan salah satu dari berikut: :values.',
    'enum' => 'Isian :attribute yang dipilih tidak valid.',
    'exists' => 'Isian :attribute yang dipilih tidak valid atau tidak terdaftar.',
    'file' => 'Isian :attribute harus berupa sebuah berkas.',
    'filled' => 'Isian :attribute harus memiliki nilai.',
    'gt' => [
        'array' => 'Isian :attribute harus memiliki lebih dari :value anggota.',
        'file' => 'Isian :attribute harus lebih besar dari :value kilobita.',
        'numeric' => 'Isian :attribute harus lebih besar dari :value.',
        'string' => 'Isian :attribute harus lebih besar dari :value karakter.',
    ],
    'gte' => [
        'array' => 'Isian :attribute harus terdiri dari :value anggota atau lebih.',
        'file' => 'Isian :attribute harus lebih besar dari atau sama dengan :value kilobita.',
        'numeric' => 'Isian :attribute harus lebih besar dari atau sama dengan :value.',
        'string' => 'Isian :attribute harus lebih besar dari atau sama dengan :value karakter.',
    ],
    'image' => 'Isian :attribute harus berupa gambar.',
    'in' => 'Isian :attribute yang dipilih tidak valid.',
    'in_array' => 'Isian :attribute tidak ada di dalam :other.',
    'integer' => 'Isian :attribute harus berupa bilangan bulat.',
    'ip' => 'Isian :attribute harus berupa alamat IP yang valid.',
    'ipv4' => 'Isian :attribute harus berupa alamat IPv4 yang valid.',
    'ipv6' => 'Isian :attribute harus berupa alamat IPv6 yang valid.',
    'json' => 'Isian :attribute harus berupa string JSON yang valid.',
    'lt' => [
        'array' => 'Isian :attribute harus memiliki kurang dari :value anggota.',
        'file' => 'Isian :attribute harus lebih kecil dari :value kilobita.',
        'numeric' => 'Isian :attribute harus lebih kecil dari :value.',
        'string' => 'Isian :attribute harus lebih kecil dari :value karakter.',
    ],
    'lte' => [
        'array' => 'Isian :attribute tidak boleh memiliki lebih dari :value anggota.',
        'file' => 'Isian :attribute harus lebih kecil dari atau sama dengan :value kilobita.',
        'numeric' => 'Isian :attribute harus lebih kecil dari atau sama dengan :value.',
        'string' => 'Isian :attribute harus lebih kecil dari atau sama dengan :value karakter.',
    ],
    'max' => [
        'array' => 'Isian :attribute maksimal terdiri dari :max anggota.',
        'file' => 'Isian :attribute maksimal berukuran :max kilobita.',
        'numeric' => 'Isian :attribute maksimal bernilai :max.',
        'string' => 'Isian :attribute maksimal berisi :max karakter.',
    ],
    'mimes' => 'Isian :attribute harus berupa berkas berformat: :values.',
    'mimetypes' => 'Isian :attribute harus berupa berkas berformat: :values.',
    'min' => [
        'array' => 'Isian :attribute minimal terdiri dari :min anggota.',
        'file' => 'Isian :attribute minimal berukuran :min kilobita.',
        'numeric' => 'Isian :attribute minimal bernilai :min.',
        'string' => 'Isian :attribute minimal berisi :min karakter.',
    ],
    'not_in' => 'Isian :attribute yang dipilih tidak valid.',
    'numeric' => 'Isian :attribute harus berupa angka.',
    'present' => 'Isian :attribute wajib ada.',
    'required' => 'Kolom :attribute wajib diisi.',
    'required_if' => 'Kolom :attribute wajib diisi bila :other adalah :value.',
    'required_unless' => 'Kolom :attribute wajib diisi kecuali :other memiliki nilai :values.',
    'required_with' => 'Kolom :attribute wajib diisi bila terdapat :values.',
    'required_with_all' => 'Kolom :attribute wajib diisi bila terdapat :values.',
    'required_without' => 'Kolom :attribute wajib diisi bila tidak terdapat :values.',
    'required_without_all' => 'Kolom :attribute wajib diisi bila sama sekali tidak terdapat :values.',
    'same' => 'Isian :attribute dan :other harus sama.',
    'size' => [
        'array' => 'Isian :attribute harus mengandung :size anggota.',
        'file' => 'Isian :attribute harus berukuran :size kilobyte.',
        'numeric' => 'Isian :attribute harus berukuran :size.',
        'string' => 'Isian :attribute harus berukuran :size karakter.',
    ],
    'starts_with' => 'Isian :attribute harus diawali dengan salah satu dari berikut: :values.',
    'string' => 'Isian :attribute harus berupa string.',
    'timezone' => 'Isian :attribute harus berupa zona waktu yang valid.',
    'unique' => 'Isian :attribute sudah digunakan sebelumnya.',
    'uploaded' => 'Berkas :attribute gagal diunggah.',
    'url' => 'Format isian :attribute tidak valid.',
    'uuid' => 'Isian :attribute harus berupa UUID yang valid.',

    /*
    |--------------------------------------------------------------------------
    | Baris Bahasa Kustom untuk Validasi
    |--------------------------------------------------------------------------
    */

    'custom' => [
        'attribute-name' => [
            'rule-name' => 'custom-message',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Kustom Atribut Validasi
    |--------------------------------------------------------------------------
    */

    'attributes' => [
        'applicant_name' => 'Nama Lengkap Pemohon',
        'nik' => 'NIK Pemohon',
        'birth_place' => 'Tempat Lahir',
        'birth_date' => 'Tanggal Lahir',
        'religion' => 'Agama',
        'job' => 'Pekerjaan',
        'address' => 'Alamat Domisili',
        'village_id' => 'Asal Kelurahan / Desa',
        'marriage_location' => 'Tempat / Lokasi Pernikahan',
        'phone_number' => 'Nomor WhatsApp / HP',
        'service_type' => 'Jenis Permohonan Surat',
        'sub_type_note' => 'Catatan Tambahan',
        'attachment' => 'Berkas Persyaratan',
        'facility_type' => 'Jenis Fasilitas Diminta',
        'usage_date' => 'Tanggal Penggunaan',
        'usage_time' => 'Waktu Penggunaan',
        'facility_location' => 'Tempat / Lokasi Fasilitas',
        'purpose_description' => 'Uraian Keperluan Penggunaan',
        'reference_number' => 'Nomor Surat Permohonan Pemohon',
        'reference_date' => 'Tanggal Surat Permohonan Pemohon',
    ],

];

