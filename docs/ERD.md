# ERD — SIM Sekolah

Dibuat dari skema migrasi aktif. Diagram memakai sintaks Mermaid `erDiagram`; buka file ini di IDE/GitHub/VS Code dengan ekstensi Mermaid untuk melihat render grafisnya.

Tabel infrastruktur (`cache`, `jobs`, `sessions`, `password_reset_tokens`, `settings`) dan tabel pivot spatie permission (`model_has_permissions`, `role_has_permissions`) diringkas agar diagram tetap terbaca.

```mermaid
erDiagram
    users {
        bigint id PK
        string name
        string username UK
        string email UK "nullable"
        string password
        bool is_active
        bool must_change_password
        timestamp last_login_at
    }

    employees {
        bigint id PK
        bigint user_id FK
        string nip
        string nuptk
        string full_name
        string position
        string employment_status
    }

    students {
        bigint id PK
        bigint user_id FK
        string nis
        string nisn
        string full_name
        date enrollment_date
        string status
    }

    guardians {
        bigint id PK
        bigint student_id FK
        bigint user_id FK
        string name
        string relationship
        string phone
    }

    academic_years {
        bigint id PK
        string year
        bool is_active
        date start_date
        date end_date
    }

    semesters {
        bigint id PK
        bigint academic_year_id FK
        string name
        int number
        bool is_active
    }

    rooms {
        bigint id PK
        string code
        string name
        int capacity
        string type
    }

    subjects {
        bigint id PK
        string code
        string name
        string short_name
        string category
    }

    school_classes {
        bigint id PK
        bigint academic_year_id FK
        bigint room_id FK
        bigint homeroom_employee_id FK
        string grade_level
        string parallel
        string name
        bool is_active
    }

    class_members {
        bigint id PK
        bigint school_class_id FK
        bigint student_id FK
        timestamp joined_at
        timestamp left_at
        string status
    }

    student_mutations {
        bigint id PK
        bigint student_id FK
        bigint academic_year_id FK
        bigint approved_by FK
        string type
        date date
        string reason
    }

    subject_teachers {
        bigint id PK
        bigint employee_id FK
        bigint subject_id FK
        bigint school_class_id FK
        bigint academic_year_id FK
        bigint semester_id FK
    }

    student_attendances {
        bigint id PK
        bigint student_id FK
        bigint school_class_id FK
        bigint semester_id FK
        bigint recorded_by FK
        date date
        string status
    }

    teacher_attendances {
        bigint id PK
        bigint employee_id FK
        bigint semester_id FK
        bigint recorded_by FK
        date date
        string status
    }

    teaching_journals {
        bigint id PK
        bigint subject_teacher_id FK
        bigint school_class_id FK
        bigint semester_id FK
        date date
        int lesson_hour_start
        int lesson_hour_end
        string topic
    }

    grade_components {
        bigint id PK
        bigint subject_teacher_id FK
        string name
        string type "pengetahuan/keterampilan"
        int weight
        int sort_order
    }

    student_grades {
        bigint id PK
        bigint grade_component_id FK
        bigint student_id FK
        decimal score
    }

    report_cards {
        bigint id PK
        bigint student_id FK
        bigint school_class_id FK
        bigint semester_id FK
        bigint approved_by FK
        string status
        text homeroom_notes
    }

    report_card_details {
        bigint id PK
        bigint report_card_id FK
        bigint subject_id FK
        int knowledge_score
        int skill_score
        int attitude_score
    }

    fee_types {
        bigint id PK
        string name
        string category
        decimal amount
        string period
        bool is_active
    }

    bills {
        bigint id PK
        bigint student_id FK
        bigint fee_type_id FK
        bigint academic_year_id FK
        string month
        decimal amount
        string status
    }

    payments {
        bigint id PK
        bigint bill_id FK
        bigint student_id FK
        bigint received_by FK
        string receipt_number
        decimal amount_paid
        date paid_at
        string method
    }

    time_slots {
        bigint id PK
        int slot_number
        time start_time
        time end_time
        bool is_break
    }

    schedules {
        bigint id PK
        bigint academic_year_id FK
        bigint semester_id FK
        bigint school_class_id FK
        bigint subject_id FK
        bigint employee_id FK
        bigint room_id FK
        bigint time_slot_id FK
        int day_of_week
    }

    course_materials {
        bigint id PK
        bigint subject_teacher_id FK
        bigint created_by FK
        string title
        text content
        string file_path
        timestamp published_at
    }

    assignments {
        bigint id PK
        bigint subject_teacher_id FK
        bigint created_by FK
        string title
        text description
        decimal max_score
        date due_date
    }

    submissions {
        bigint id PK
        bigint assignment_id FK
        bigint student_id FK
        bigint graded_by FK
        string file_path
        decimal score
        text feedback
        timestamp submitted_at
    }

    announcements {
        bigint id PK
        bigint created_by FK
        string title
        text content
        string target_type
        string target_value
        timestamp published_at
        timestamp expires_at
    }

    audit_logs {
        bigint id PK
        bigint user_id FK
        string event
        string auditable_type
        bigint auditable_id
        json old_values
        json new_values
        string ip_address
    }

    roles {
        bigint id PK
        string name
        string guard_name
    }

    permissions {
        bigint id PK
        string name
        string guard_name
    }

    model_has_roles {
        bigint role_id FK
        string model_type
        bigint model_id
    }

    users ||--o| employees : "data pegawai"
    users ||--o| students : "data siswa"
    users ||--o{ guardians : "akun orang tua"
    users ||--o{ audit_logs : "mencatat"
    users ||--o{ student_attendances : "recorded_by"
    users ||--o{ student_mutations : "menyetujui"
    users ||--o{ report_cards : "menyetujui"
    users ||--o{ payments : "menerima"
    users ||--o{ teacher_attendances : "recorded_by"
    users ||--o{ course_materials : "membuat"
    users ||--o{ assignments : "membuat"
    users ||--o{ submissions : "menilai"
    users ||--o{ announcements : "membuat"
    users ||--o{ model_has_roles : "memiliki peran"
    roles ||--o{ model_has_roles : ""
    roles ||--o{ permissions : "role_has_permissions"

    academic_years ||--o{ semesters : ""
    academic_years ||--o{ school_classes : ""
    academic_years ||--o{ subject_teachers : ""
    academic_years ||--o{ bills : ""
    academic_years ||--o{ schedules : ""
    academic_years ||--o{ student_mutations : ""

    semesters ||--o{ subject_teachers : ""
    semesters ||--o{ student_attendances : ""
    semesters ||--o{ teacher_attendances : ""
    semesters ||--o{ teaching_journals : ""
    semesters ||--o{ report_cards : ""
    semesters ||--o{ schedules : ""

    rooms ||--o{ school_classes : ""
    rooms ||--o{ schedules : ""

    subjects ||--o{ subject_teachers : ""
    subjects ||--o{ report_card_details : ""
    subjects ||--o{ schedules : ""

    school_classes ||--o{ class_members : ""
    school_classes ||--o{ subject_teachers : ""
    school_classes ||--o{ student_attendances : ""
    school_classes ||--o{ teaching_journals : ""
    school_classes ||--o{ report_cards : ""
    school_classes ||--o{ schedules : ""

    students ||--o{ guardians : "orang tua"
    students ||--o{ class_members : "keanggotaan kelas"
    students ||--o{ student_mutations : ""
    students ||--o{ student_attendances : ""
    students ||--o{ student_grades : ""
    students ||--o{ report_cards : ""
    students ||--o{ bills : ""
    students ||--o{ payments : ""
    students ||--o{ submissions : ""

    employees ||--o{ school_classes : "wali kelas"
    employees ||--o{ subject_teachers : "mengajar"
    employees ||--o{ teacher_attendances : ""
    employees ||--o{ schedules : "mengajar"

    subject_teachers ||--o{ grade_components : "komponen nilai"
    subject_teachers ||--o{ teaching_journals : ""
    subject_teachers ||--o{ course_materials : ""
    subject_teachers ||--o{ assignments : ""

    grade_components ||--o{ student_grades : ""

    report_cards ||--o{ report_card_details : ""

    fee_types ||--o{ bills : ""
    bills ||--o{ payments : "pembayaran"

    time_slots ||--o{ schedules : ""
    assignments ||--o{ submissions : ""
```

## Catatan desain

- **`subject_teachers`** adalah tabel jembatan pusat: satu baris = satu penugasan guru mengajar mata pelajaran tertentu, di kelas tertentu, tahun ajaran tertentu, semester tertentu. Nilai, jurnal mengajar, materi, dan tugas semuanya bergantung ke tabel ini, bukan langsung ke kombinasi guru-subjek.
- **`class_members`** menyimpan riwayat keanggotaan siswa per kelas (`joined_at`, `left_at`, `status`), sehingga relasi siswa-kelas bersifat historis, bukan hanya status saat ini.
- **`guardians`** mengikat satu akun `users` ke satu siswa melalui `user_id` + `student_id`; satu orang tua bisa punya baris untuk beberapa anak.
- **`report_card_details`** menyimpan nilai per mata pelajaran (pengetahuan, keterampilan, sikap) dan ditautkan ke `subject`, bukan ke `subject_teachers`, supaya rapor tetap benar walau penugasan guru berubah.
- Tabel sistem (`cache`, `jobs`, `sessions`, `password_reset_tokens`, `settings`) tidak digambar karena tidak berhubungan langsung dengan domain sekolah.
