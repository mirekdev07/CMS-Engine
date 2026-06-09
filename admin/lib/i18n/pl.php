<?php
// admin/lib/i18n/pl.php
return [
    // Generic
    'app.title'                  => 'Panel admina',
    'btn.save'                   => 'Zapisz',
    'btn.cancel'                 => 'Anuluj',
    'btn.create'                 => 'Utwórz',
    'btn.delete'                 => 'Usuń',
    'btn.edit'                   => 'Edytuj',
    'btn.preview'                => 'Podgląd',
    'btn.logout'                 => 'Wyloguj',
    'btn.login'                  => 'Zaloguj',
    'btn.add_page'               => '+ Dodaj stronę',
    'btn.add_item'               => '+ Dodaj element',
    'btn.remove'                 => 'Usuń',

    // Status
    'status.saving'              => 'Zapisuję...',
    'status.saved'               => '✓ Zapisano',
    'status.error'               => '✗ Błąd',

    // Auth / login
    'auth.login_title'           => 'Logowanie do panelu',
    'auth.login_label'           => 'Login',
    'auth.password_label'        => 'Hasło',
    'auth.invalid_credentials'   => 'Niepoprawny login lub hasło.',
    'auth.fill_all'              => 'Wypełnij oba pola.',
    'auth.session_expired'       => 'Sesja wygasła, spróbuj ponownie.',
    'auth.too_many_attempts'     => 'Zbyt wiele nieudanych prób. Spróbuj ponownie za godzinę.',

    // Dashboard
    'dashboard.pages_heading'    => 'Strony',
    'dashboard.col_name'         => 'Nazwa',
    'dashboard.col_type'         => 'Typ',
    'dashboard.col_url'          => 'URL',
    'dashboard.delete_confirm'   => 'Usunąć stronę "{slug}"? Tej operacji nie można cofnąć.',

    // Add page modal
    'add_page.title'             => 'Dodaj nową stronę',
    'add_page.label'             => 'Nazwa strony',
    'add_page.slug'              => 'Adres URL (slug, opcjonalnie — wygenerujemy z nazwy)',
    'add_page.slug_placeholder'  => 'np. promocje',
    'add_page.template'          => 'Typ strony',
    'add_page.error_label_required' => 'Nazwa strony jest wymagana.',
    'add_page.error_invalid_slug'   => 'Nieprawidłowy slug (dozwolone: a-z, 0-9, -; nie "home" ani "admin").',
    'add_page.error_template'    => 'Niedozwolony typ strony.',
    'add_page.error_duplicate'   => 'Strona z takim adresem URL już istnieje.',

    // Editor
    'editor.back_to_pages'       => '← Strony',
    'editor.required_marker'     => '*',
    'editor.image_empty'         => 'brak obrazu',
    'editor.list_new_item'       => 'Nowy element',
    'editor.list_remove_confirm' => 'Usunąć ten element?',
    'editor.upload_too_large'    => 'Plik za duży (max {mb} MB).',
    'editor.upload_success'      => 'Zdjęcie wgrane.',
    'editor.upload_error'        => 'Błąd uploadu.',
    'editor.network_error'       => 'Błąd sieci.',
    'editor.drag_to_reorder'     => 'Przeciągnij aby zmienić kolejność',

    // Validation errors (server-side)
    'val.field_required'         => 'Pole {key} jest wymagane.',
    'val.url_invalid'            => 'Pole {key} musi być poprawnym URL.',
    'val.image_path_invalid'     => 'Pole {key} ma nieprawidłową ścieżkę obrazka.',
    'val.list_min_one'           => 'Pole {key} wymaga przynajmniej jednego elementu.',

    // Server errors / API
    'err.method_not_allowed'     => 'Metoda niedozwolona.',
    'err.not_authenticated'      => 'Brak autoryzacji.',
    'err.csrf_invalid'           => 'CSRF token nieprawidłowy.',
    'err.invalid_slug'           => 'Nieprawidłowy slug.',
    'err.page_not_found'         => 'Strona nie znaleziona.',
    'err.unknown_template'       => 'Nieznany template: {tpl}.',
    'err.save_failed'            => 'Zapis nie powiódł się.',
    'err.delete_protected'       => 'Tej strony nie można usunąć.',
    'err.no_file'                => 'Brak pliku.',
    'err.upload_failed'          => 'Upload nie powiódł się.',
    'err.file_too_large'         => 'Plik za duży (max {mb} MB).',
    'err.bad_extension'          => 'Niedozwolony format pliku.',
    'err.bad_mime'               => 'Nieprawidłowy MIME ({mime}).',
    'err.not_image'              => 'Plik nie jest prawidłowym obrazem.',
    'err.cannot_save_file'       => 'Nie można zapisać pliku.',
    'err.cannot_create_dir'      => 'Nie można utworzyć katalogu.',

    // Setup
    'setup.title'                => 'Setup panelu admina',
    'setup.heading'              => 'SaaS Admin Panel — pierwsza konfiguracja',
    'setup.login_label'          => 'Login admina',
    'setup.password_label'       => 'Hasło (min. 8 znaków)',
    'setup.password_confirm'     => 'Powtórz hasło',
    'setup.btn'                  => 'Skonfiguruj',
    'setup.passwords_mismatch'   => 'Hasła się nie zgadzają.',
    'setup.password_short'       => 'Hasło musi mieć min. 8 znaków.',
    'setup.fill_all'             => 'Wypełnij wszystkie pola.',
    'setup.already_configured'   => 'Setup już ukończony. Usuń config.php aby uruchomić ponownie.',
    'setup.check_schema_ok'      => 'admin/data/schema.json istnieje',
    'setup.check_schema_missing' => 'Brak pliku admin/data/schema.json — dostarcz schemę przed setupem.',
    'setup.check_pages_ok'       => 'admin/data/pages.json istnieje',
    'setup.check_pages_missing'  => 'Brak pliku admin/data/pages.json.',
    'setup.check_data_writable'  => 'admin/data/ ma prawa zapisu',
    'setup.check_data_unwritable' => 'Brak praw zapisu do admin/data/.',
    'setup.check_uploads_writable' => 'uploads/ ma prawa zapisu',
    'setup.check_uploads_unwritable' => 'Brak praw zapisu do uploads/.',
    'setup.check_config_saved'   => 'config.php zapisany',
    'setup.cannot_save_config'   => 'Nie można zapisać config.php.',
    'setup.success'              => 'Setup ukończony.',
    'setup.remember_remove'      => 'Pamiętaj usunąć /admin/setup.php z hostingu po ukończeniu setupu.',
    'setup.go_to_login'          => 'Przejdź do logowania →',

    // Public site (used by Engine helper if needed)
    'site.404_title'             => 'Strona nie znaleziona',
    'site.404_text'              => 'Strona, której szukasz, nie istnieje.',
    'site.go_home'               => 'Wróć na stronę główną',

    // Account / change password
    'nav.section_account'        => 'Konto',
    'nav.account'                => 'Ustawienia',
    'account.heading'            => 'Ustawienia konta',
    'account.change_password'    => 'Zmiana hasła',
    'account.current_password'   => 'Aktualne hasło',
    'account.new_password'       => 'Nowe hasło (min. 8 znaków)',
    'account.confirm_password'   => 'Powtórz nowe hasło',
    'account.btn_save_password'  => 'Zaktualizuj hasło',
    'account.password_changed'   => 'Hasło zaktualizowane',
    'account.wrong_current'      => 'Nieprawidłowe aktualne hasło.',
    'account.passwords_mismatch' => 'Nowe hasła nie są zgodne.',
    'account.password_short'     => 'Hasło musi mieć min. 8 znaków.',

    // Backup
    'backup.title'               => 'Kopia zapasowa',
    'backup.description'         => 'Pobierz wszystkie treści i obrazki jako plik ZIP. Trzymaj kopię w bezpiecznym miejscu.',
    'backup.btn_download'        => 'Pobierz kopię (.zip)',
    'backup.error'               => 'Nie udało się utworzyć kopii zapasowej.',
    'backup.zip_unavailable'     => 'Brak rozszerzenia ZipArchive — skontaktuj się z administratorem hostingu.',

    // Image library
    'btn.upload_new'             => 'Wgraj nowy',
    'btn.from_library'           => 'Z biblioteki',
    'image.library_title'        => 'Wybierz obraz z biblioteki',
    'image.library_empty'        => 'Biblioteka jest pusta. Wgraj pierwszy obraz w jakimkolwiek polu.',

    // Editor unsaved warning
    'editor.unsaved_warning'     => 'Masz niezapisane zmiany. Na pewno chcesz wyjść?',
    'editor.dirty_indicator'     => 'Niezapisane zmiany',
    'editor.versions_heading'    => 'Historia wersji',
    'editor.versions_empty'      => 'Brak zapisanych wersji.',
    'editor.versions_restore'    => 'Przywróć',
    'editor.versions_restored'   => 'Wersja przywrócona',
    'editor.versions_confirm'    => 'Przywrócić tę wersję? Aktualna treść trafi do historii.',

    // Sidebar nav
    'nav.section_main'           => 'Główne',
    'nav.dashboard'              => 'Strony',
    'nav.media'                  => 'Media',
    'nav.settings'               => 'Ustawienia',
    'nav.search_placeholder'     => 'Szukaj w treści…',
    'nav.view_site'              => 'Zobacz stronę',

    // Dashboard overview
    'dashboard.overview'          => 'Przegląd',
    'dashboard.stat_pages'        => 'Strony',
    'dashboard.stat_images'       => 'Obrazki',
    'dashboard.stat_uploads_size' => 'Rozmiar uploadów',
    'dashboard.stat_last_edit'    => 'Ostatnia edycja',
    'dashboard.col_modified'      => 'Zmodyfikowane',
    'dashboard.never'             => 'nigdy',

    // Page actions
    'btn.duplicate'              => 'Duplikuj',
    'btn.hide'                   => 'Ukryj',
    'btn.show'                   => 'Pokaż',
    'page.copy_suffix'           => 'kopia',
    'page.hidden_badge'          => 'Ukryta',

    // Media manager
    'media.heading'              => 'Biblioteka mediów',
    'media.intro'                => 'Wszystkie obrazki wgrane przez panel. Kliknij obraz aby zobaczyć szczegóły.',
    'media.col_name'             => 'Nazwa',
    'media.col_size'             => 'Rozmiar',
    'media.col_modified'         => 'Wgrane',
    'media.col_usage'            => 'Używane',
    'media.usage_unused'         => 'nigdzie',
    'media.usage_in'             => 'w {pages}',
    'media.btn_delete_selected'  => 'Usuń zaznaczone',
    'media.btn_delete_unused'    => 'Usuń nieużywane',
    'media.confirm_delete'       => 'Usunąć {count} plików?',
    'media.no_files'             => 'Biblioteka jest pusta.',

    // Settings
    'settings.heading'           => 'Ustawienia witryny',
    'settings.site_section'      => 'Witryna',
    'settings.site_name'         => 'Nazwa witryny',
    'settings.site_name_help'    => 'Wyświetlana w nagłówku, stopce i tabie przeglądarki.',
    'settings.favicon'           => 'Favicon',
    'settings.favicon_help'      => 'Mała ikona widoczna w zakładce przeglądarki. Najlepiej kwadratowa, min. 32×32 px.',
    'settings.og_image'          => 'Domyślny obraz Open Graph',
    'settings.og_image_help'     => 'Pokazywany przy udostępnianiu strony na Facebook/LinkedIn. Idealnie 1200×630 px.',
    'settings.analytics'         => 'Analityka (snippet HTML)',
    'settings.analytics_help'    => 'Wklej snippet z Google Analytics, Plausible itp. Zostanie wstrzyknięty w &lt;head&gt; każdej strony.',
    'settings.btn_save'          => 'Zapisz ustawienia',
    'settings.saved'             => 'Ustawienia zapisane',

    // Sitemap/robots (minimal)
    'sitemap.error'              => 'Nie udało się wygenerować sitemap.',

    // Global search
    'search.heading'             => 'Wyniki wyszukiwania',
    'search.no_results'          => 'Brak wyników dla „{q}".',
    'search.match_in'            => 'w „{label}"',
    'search.results_count'       => '{count} wyników',

    // Messages / contact form
    'nav.messages'                => 'Wiadomości',
    'messages.heading'            => 'Wiadomości z formularza',
    'messages.empty'              => 'Brak wiadomości.',
    'messages.unread_badge'       => 'Nowa',
    'messages.col_from'           => 'Od',
    'messages.col_when'           => 'Kiedy',
    'messages.col_subject'        => 'Wiadomość',
    'messages.btn_mark_read'      => 'Oznacz przeczytane',
    'messages.btn_mark_unread'    => 'Oznacz nieprzeczytane',
    'messages.btn_delete'         => 'Usuń',
    'messages.confirm_delete'     => 'Usunąć wiadomość?',
    'messages.unread_count'       => '{count} nieprzeczytanych',
    'form.success'                => 'Dziękujemy! Wiadomość została wysłana.',
    'form.error'                  => 'Coś poszło nie tak. Spróbuj ponownie.',
    'form.field_required'         => 'To pole jest wymagane.',
    'form.field_email_invalid'    => 'Podaj poprawny adres e-mail.',
    'form.honeypot_caught'        => 'Wiadomość odrzucona (spam).',

    // Image alt text
    'editor.image_alt_label'      => 'Tekst alternatywny (alt)',
    'editor.image_alt_help'       => 'Krótki opis obrazka dla osób z czytnikiem ekranu i SEO.',

    // Auto-save
    'editor.autosave_found'       => 'Wykryto niezapisane zmiany z poprzedniej sesji.',
    'editor.autosave_restore'     => 'Przywróć',
    'editor.autosave_dismiss'     => 'Odrzuć',
    'editor.autosave_age'         => 'sprzed {when}',

    // Embed
    'editor.embed_help'           => 'Wklej link do YouTube, Vimeo lub Map Google.',
    'editor.embed_invalid'        => 'Nieobsługiwany link. Akceptujemy YouTube, Vimeo, Google Maps.',

    // Keyboard shortcuts dialog
    'shortcuts.heading'           => 'Skróty klawiszowe',
    'shortcuts.save'              => 'Zapisz formularz',
    'shortcuts.preview'           => 'Podgląd publicznej strony',
    'shortcuts.close'             => 'Zamknij okno',
    'shortcuts.help'              => 'Pokaż tę pomoc',

    // Recent activity (dashboard)
    'dashboard.recent_activity'   => 'Ostatnie zmiany',
    'dashboard.no_activity'       => 'Brak edycji.',

    // Image lightbox
    'image.zoom_close'            => 'Zamknij',

    // Internal link picker
    'editor.link_pick_btn'        => 'Wybierz stronę',
    'editor.link_external'        => 'Zewnętrzny URL',

    // Diff view
    'editor.versions_diff'        => 'Pokaż zmiany',
    'editor.versions_diff_heading'=> 'Porównanie z aktualną wersją',
    'editor.versions_added'       => 'dodano',
    'editor.versions_removed'     => 'usunięto',
    'editor.versions_no_changes'  => 'Brak różnic.',

    // Custom CSS in settings
    'settings.custom_css'         => 'Własny CSS',
    'settings.custom_css_help'    => 'Wstrzyknięty w &lt;head&gt; każdej publicznej strony. Użyj do drobnych korekt (kolory, marginesy).',

    // Page quick-start
    'add_page.starter_label'      => 'Punkt startowy',
    'add_page.starter_empty'      => 'Pusta strona',
    'add_page.starter_intro'      => 'Strona z wstępem',
    'add_page.starter_full'       => 'Strona z wstępem i sekcjami',
];
