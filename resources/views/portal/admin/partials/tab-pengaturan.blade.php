@php
    $s = $settings;
    $sections = [
        'identitas' => 'Identitas & Beranda',
        'tanggal' => 'Tanggal & Countdown',
        'venue' => 'Lokasi & Venue',
        'kontak' => 'Kontak & Sosial',
        'biaya' => 'Biaya & Rekening',
        'halaman_khusus' => 'Program, Abstrak & Registrasi',
    ];
@endphp

<div class="rv-toolbar">
    <nav class="rv-tabs" aria-label="Kategori pengaturan website">
        @foreach ($sections as $sKey => $sLabel)
            <a href="{{ route('portal.admin', ['tab' => 'pengaturan', 'section' => $sKey]) }}" class="{{ $subTab === $sKey ? 'is-active' : '' }}">{{ $sLabel }}</a>
        @endforeach
    </nav>
</div>

<div class="ps-narrow">
    <form method="POST" action="{{ route('portal.admin.settings.save') }}" class="ed-panel">
        @csrf
        <input type="hidden" name="_section" value="{{ $subTab }}">

        <div class="ed-panel-head">
            <div>
                <h2 class="ed-panel-title">{{ $sections[$subTab] ?? 'Pengaturan Website' }}</h2>
                <p class="ed-panel-sub">Perubahan langsung aktif di Beranda, Navbar, Footer, seluruh halaman publik, dan Portal Peserta.</p>
            </div>
        </div>

        <div class="ed-panel-body">
            @if ($subTab === 'identitas')
                <div class="ed-form-grid">
                    <div class="ed-field"><label>Nama Singkat Konferensi</label><input name="site_short_name" value="{{ $s['site_short_name'] }}" required></div>
                    <div class="ed-field"><label>Tahun Edisi</label><input name="site_edition_year" value="{{ $s['site_edition_year'] }}" required></div>
                    <div class="ed-field ed-field-full"><label>Nama Lengkap Konferensi</label><input name="site_full_name" value="{{ $s['site_full_name'] }}" required></div>
                    <div class="ed-field ed-field-full"><label>Label Atas Hero (Eyebrow)</label><input name="hero_eyebrow" value="{{ $s['hero_eyebrow'] }}"></div>
                    <div class="ed-field ed-field-full"><label>Subjudul Hero Beranda</label><textarea name="hero_subtitle" rows="2">{{ $s['hero_subtitle'] }}</textarea></div>
                    <div class="ed-field ed-field-full"><label>Tema Konferensi</label><input name="conference_theme" value="{{ $s['conference_theme'] }}"></div>
                    <div class="ed-field ed-field-full"><label>Paragraf Tentang ICSoLT (1)</label><textarea name="about_paragraph_1" rows="3">{{ $s['about_paragraph_1'] }}</textarea></div>
                    <div class="ed-field ed-field-full"><label>Paragraf Tentang ICSoLT (2)</label><textarea name="about_paragraph_2" rows="3">{{ $s['about_paragraph_2'] }}</textarea></div>
                    <div class="ed-field ed-field-full"><label>Deskripsi Singkat Footer</label><textarea name="footer_tagline" rows="2">{{ $s['footer_tagline'] }}</textarea></div>
                    <div class="ed-field ed-field-full"><label>Hak Cipta Footer</label><input name="footer_copyright" value="{{ $s['footer_copyright'] }}"></div>
                    <div class="ed-field ed-field-full"><label>Catatan Kaki Footer</label><input name="footer_disclaimer" value="{{ $s['footer_disclaimer'] }}"></div>
                </div>

            @elseif ($subTab === 'tanggal')
                <div class="ed-form-grid">
                    <div class="ed-field"><label>Tanggal Mulai Konferensi</label><input type="date" name="conference_start_date" value="{{ $s['conference_start_date'] }}" required></div>
                    <div class="ed-field"><label>Tanggal Selesai Konferensi</label><input type="date" name="conference_end_date" value="{{ $s['conference_end_date'] }}" required></div>
                    <div class="ed-field"><label>Batas Kirim Abstrak (Countdown Timer)</label><input type="date" name="abstract_deadline_date" value="{{ $s['abstract_deadline_date'] }}" required></div>
                    <div class="ed-field"><label>Status Tanggal</label><input name="dates_status_note" value="{{ $s['dates_status_note'] }}"></div>
                    <div class="ed-field"><label>Pemberitahuan Penerimaan (LOA)</label><input name="acceptance_notice_label" value="{{ $s['acceptance_notice_label'] }}" required></div>
                    <div class="ed-field"><label>Batas Early Bird</label><input name="early_registration_label" value="{{ $s['early_registration_label'] }}" required></div>
                    <div class="ed-field"><label>Batas Camera-Ready</label><input name="camera_ready_label" value="{{ $s['camera_ready_label'] }}" required></div>
                    <div class="ed-field" style="display: flex; align-items: flex-end;">
                        <label style="display: inline-flex; align-items: center; gap: 8px; cursor: pointer; margin-bottom: 8px;">
                            <input type="checkbox" name="auto_format_dates" value="1" checked style="width: auto;">
                            Otomatis perbarui teks tanggal &amp; Hari 1–3 dari kalender
                        </label>
                    </div>
                </div>

                <details style="margin-top: 16px; border: 1px solid var(--ed-rule); border-radius: 10px; padding: 12px 14px; background: var(--ed-canvas);">
                    <summary style="cursor: pointer; font-size: 13px; font-weight: 600; color: var(--ed-muted);">
                        Opsi Lanjutan: Format Teks Tanggal Manual &amp; Label Hari 1–3
                    </summary>
                    <div class="ed-form-grid" style="margin-top: 12px;">
                        <div class="ed-field"><label>Teks Tanggal Konferensi (Lengkap)</label><input name="conference_dates_label" value="{{ $s['conference_dates_label'] }}"></div>
                        <div class="ed-field"><label>Teks Tanggal Konferensi (Singkat)</label><input name="conference_dates_short" value="{{ $s['conference_dates_short'] }}"></div>
                        <div class="ed-field"><label>Teks Batas Abstrak (Lengkap)</label><input name="abstract_deadline_label" value="{{ $s['abstract_deadline_label'] }}"></div>
                        <div class="ed-field"><label>Teks Batas Abstrak (Singkat)</label><input name="abstract_deadline_short" value="{{ $s['abstract_deadline_short'] }}"></div>
                        <div class="ed-field"><label>Batas Early Bird (Singkat)</label><input name="early_registration_short" value="{{ $s['early_registration_short'] }}"></div>
                        <div class="ed-field"><label>Batas Camera-Ready (Singkat)</label><input name="camera_ready_short" value="{{ $s['camera_ready_short'] }}"></div>
                        <div class="ed-field"><label>Label Hari 1</label><input name="program_day_1_date" value="{{ $s['program_day_1_date'] }}"></div>
                        <div class="ed-field"><label>Label Hari 2</label><input name="program_day_2_date" value="{{ $s['program_day_2_date'] }}"></div>
                        <div class="ed-field"><label>Label Hari 3</label><input name="program_day_3_date" value="{{ $s['program_day_3_date'] }}"></div>
                    </div>
                </details>

            @elseif ($subTab === 'venue')
                <div class="ed-form-grid">
                    <div class="ed-field"><label>Kota / Destinasi Utama</label><input name="destination" value="{{ $s['destination'] }}" required></div>
                    <div class="ed-field"><label>Kawasan / Area Venue</label><input name="venue_area" value="{{ $s['venue_area'] }}" required></div>
                    <div class="ed-field"><label>Catatan Area di Hero</label><input name="venue_area_note" value="{{ $s['venue_area_note'] }}"></div>
                    <div class="ed-field"><label>Nama Gedung / Hotel Resmi</label><input name="venue_specific" value="{{ $s['venue_specific'] }}"></div>
                    <div class="ed-field ed-field-full"><label>Format Pelaksanaan</label><input name="conference_format" value="{{ $s['conference_format'] }}"></div>
                    <div class="ed-field ed-field-full"><label>Judul Seksi Venue di Beranda</label><input name="venue_heading" value="{{ $s['venue_heading'] }}"></div>
                    <div class="ed-field ed-field-full"><label>Deskripsi Venue di Beranda</label><textarea name="venue_description" rows="3">{{ $s['venue_description'] }}</textarea></div>
                </div>

            @elseif ($subTab === 'kontak')
                <div class="ed-form-grid">
                    <div class="ed-field"><label>Email Sekretariat Resmi</label><input type="email" name="contact_email" value="{{ $s['contact_email'] }}" required></div>
                    <div class="ed-field"><label>Nomor Telepon / WhatsApp (Tampilan)</label><input name="contact_phone" value="{{ $s['contact_phone'] }}" required></div>
                    <div class="ed-field"><label>Nomor WhatsApp wa.me (Angka Saja)</label><input name="whatsapp_number" value="{{ $s['whatsapp_number'] }}" required><span class="ed-hint">Contoh: 628113802027</span></div>
                    <div class="ed-field"><label>Alamat / Lokasi Sekretariat</label><input name="contact_address" value="{{ $s['contact_address'] }}" required></div>
                    <div class="ed-field ed-field-full"><label>Estimasi Waktu Respon</label><input name="contact_response_time" value="{{ $s['contact_response_time'] }}"></div>
                    <div class="ed-field ed-field-full"><label>Catatan Kontak di Footer</label><textarea name="contact_email_note" rows="2">{{ $s['contact_email_note'] }}</textarea></div>
                    <div class="ed-field ed-field-full"><label>Teks Bar Atas Website (Kosongkan agar otomatis)</label><input name="utility_bar_text" value="{{ $s['utility_bar_text'] }}"></div>
                    <div class="ed-field"><label>URL Instagram (Opsional)</label><input type="url" name="instagram_url" value="{{ $s['instagram_url'] }}" placeholder="https://instagram.com/..."></div>
                    <div class="ed-field"><label>URL LinkedIn (Opsional)</label><input type="url" name="linkedin_url" value="{{ $s['linkedin_url'] }}" placeholder="https://linkedin.com/..."></div>
                    <div class="ed-field ed-field-full"><label>URL YouTube (Opsional)</label><input type="url" name="youtube_url" value="{{ $s['youtube_url'] }}" placeholder="https://youtube.com/..."></div>
                </div>

            @elseif ($subTab === 'biaya')
                <div class="ed-form-grid">
                    <div class="ed-field"><label>In-Person Presenter · Early (USD)</label><input type="number" name="fee_presenter_early" value="{{ $s['fee_presenter_early'] }}" required></div>
                    <div class="ed-field"><label>In-Person Presenter · Standard (USD)</label><input type="number" name="fee_presenter_standard" value="{{ $s['fee_presenter_standard'] }}" required></div>
                    <div class="ed-field"><label>Student Presenter · Early (USD)</label><input type="number" name="fee_student_early" value="{{ $s['fee_student_early'] }}" required></div>
                    <div class="ed-field"><label>Student Presenter · Standard (USD)</label><input type="number" name="fee_student_standard" value="{{ $s['fee_student_standard'] }}" required></div>
                    <div class="ed-field"><label>In-Person Attendee · Early (USD)</label><input type="number" name="fee_attendee_early" value="{{ $s['fee_attendee_early'] }}" required></div>
                    <div class="ed-field"><label>In-Person Attendee · Standard (USD)</label><input type="number" name="fee_attendee_standard" value="{{ $s['fee_attendee_standard'] }}" required></div>
                    <div class="ed-field"><label>Virtual Presenter · Early (USD)</label><input type="number" name="fee_virtual_presenter_early" value="{{ $s['fee_virtual_presenter_early'] }}" required></div>
                    <div class="ed-field"><label>Virtual Presenter · Standard (USD)</label><input type="number" name="fee_virtual_presenter_standard" value="{{ $s['fee_virtual_presenter_standard'] }}" required></div>
                    <div class="ed-field"><label>Virtual Attendee · Early (USD)</label><input type="number" name="fee_virtual_attendee_early" value="{{ $s['fee_virtual_attendee_early'] }}" required></div>
                    <div class="ed-field"><label>Virtual Attendee · Standard (USD)</label><input type="number" name="fee_virtual_attendee_standard" value="{{ $s['fee_virtual_attendee_standard'] }}" required></div>

                    <div class="ed-field ed-field-full" style="margin-top: 8px; padding-top: 12px; border-top: 1px solid var(--ed-rule);">
                        <strong style="font-size: 13px;">Rekening Bank Sekretariat (Tampil di Portal Peserta & Payment Info)</strong>
                    </div>
                    <div class="ed-field"><label>Nama Bank & Cabang</label><input name="bank_name" value="{{ $s['bank_name'] }}" required></div>
                    <div class="ed-field"><label>Nomor Rekening / IBAN</label><input name="bank_account_number" value="{{ $s['bank_account_number'] }}" required></div>
                    <div class="ed-field"><label>Atas Nama Rekening</label><input name="bank_account_holder" value="{{ $s['bank_account_holder'] }}" required></div>
                    <div class="ed-field"><label>Kode SWIFT / BIC</label><input name="bank_swift_code" value="{{ $s['bank_swift_code'] }}"></div>
                </div>

            @elseif ($subTab === 'halaman_khusus')
                <div class="ed-form-grid">
                    <div class="ed-field"><label>Program Hari 1 · Judul</label><input name="home_program_day1_title" value="{{ $s['home_program_day1_title'] }}"></div>
                    <div class="ed-field"><label>Program Hari 1 · Ringkasan</label><input name="home_program_day1_desc" value="{{ $s['home_program_day1_desc'] }}"></div>
                    <div class="ed-field"><label>Program Hari 2 · Judul</label><input name="home_program_day2_title" value="{{ $s['home_program_day2_title'] }}"></div>
                    <div class="ed-field"><label>Program Hari 2 · Ringkasan</label><input name="home_program_day2_desc" value="{{ $s['home_program_day2_desc'] }}"></div>
                    <div class="ed-field"><label>Program Hari 3 · Judul</label><input name="home_program_day3_title" value="{{ $s['home_program_day3_title'] }}"></div>
                    <div class="ed-field"><label>Program Hari 3 · Ringkasan</label><input name="home_program_day3_desc" value="{{ $s['home_program_day3_desc'] }}"></div>
                    <div class="ed-field"><label>Judul CTA Bawah Beranda</label><input name="home_closing_heading" value="{{ $s['home_closing_heading'] }}"></div>
                    <div class="ed-field"><label>Deskripsi CTA Bawah Beranda</label><input name="home_closing_text" value="{{ $s['home_closing_text'] }}"></div>

                    <div class="ed-field ed-field-full" style="margin-top: 8px; padding-top: 12px; border-top: 1px solid var(--ed-rule);">
                        <strong style="font-size: 13px;">Halaman Kirim Abstrak (/abstract-submission)</strong>
                    </div>
                    <div class="ed-field ed-field-full"><label>Judul Halaman Abstrak</label><input name="abstract_page_heading" value="{{ $s['abstract_page_heading'] }}"></div>
                    <div class="ed-field ed-field-full"><label>Pengantar Halaman Abstrak</label><textarea name="abstract_page_lead" rows="2">{{ $s['abstract_page_lead'] }}</textarea></div>
                    <div class="ed-field ed-field-full"><label>Poin Panduan Pengiriman (1 poin per baris)</label><textarea name="abstract_guidance_lines" rows="5">{{ $s['abstract_guidance_lines'] }}</textarea></div>

                    <div class="ed-field ed-field-full" style="margin-top: 8px; padding-top: 12px; border-top: 1px solid var(--ed-rule);">
                        <strong style="font-size: 13px;">Halaman Registrasi (/registration)</strong>
                    </div>
                    <div class="ed-field ed-field-full"><label>Judul Halaman Registrasi</label><input name="registration_page_heading" value="{{ $s['registration_page_heading'] }}"></div>
                    <div class="ed-field ed-field-full"><label>Pengantar Halaman Registrasi</label><textarea name="registration_page_lead" rows="2">{{ $s['registration_page_lead'] }}</textarea></div>
                    <div class="ed-field ed-field-full"><label>Catatan Penting di Bawah Paket</label><textarea name="registration_notice_text" rows="2">{{ $s['registration_notice_text'] }}</textarea></div>
                </div>
            @endif

            <div style="margin-top: 20px; padding-top: 16px; border-top: 1px solid var(--ed-rule); display: flex; justify-content: flex-end;">
                <button type="submit" class="ed-btn ed-btn-primary">Simpan Perubahan</button>
            </div>
        </div>
    </form>
</div>
