<?php

$S = [
    'app' => [
        'name' => 'Prono', // Prono
        'lang' => 'pl',
    ],

    'nav' => [
        'home' => 'Strona główna',        // Home
        'dms' => 'Wiadomości prywatne',    // Direct Messages
        'groups' => 'Grupy',                // Groups
        'servers' => 'Serwery',             // Servers
        'theatres' => 'Teatry',             // Theatres
        'settings' => 'Ustawienia',         // Settings
        'notifications' => 'Powiadomienia', // Notifications
    ],

    'auth' => [
        'login_title' => 'LOGOWANIE',                            // LOG-IN
        'enlist_title' => 'REJESTRACJA',                         // EN-LIST
        'email_placeholder' => 'Poczta elektroniczna',           // Electronic Mail
        'password_placeholder' => 'Hasło',                      // Password
        'password_confirm_placeholder' => 'Proszę potwierdzić hasło',   // Confirm Password
        'name_placeholder' => 'Nazwa wyświetlana',              // Display Name
        'login_button' => 'Proszę wejść',                              // Enter
        'enlist_button' => 'Proszę utworzyć konto',                      // Create Account
        'link_to_enlist' => 'Proszę utworzyć konto',                     // Create account
        'link_to_login' => 'Mam już konto',                    // Already have account
        'error_fill_fields' => 'Proszę wypełnić wszystkie pola',       // Fill all fields
        'error_invalid_credentials' => 'Nieprawidłowe dane logowania', // Invalid credentials
        'error_too_many' => 'Zbyt wiele prób. Proszę poczekać kilka minut i spróbować ponownie.', // Too many attempts. Please wait a few minutes and try again.
        'error_name_length' => 'Nazwa musi mieć od 2 do 32 znaków', // Name must be 2-32 characters
        'error_invalid_email' => 'Nieprawidłowy format adresu e-mail', // Invalid email format
        'error_password_length' => 'Hasło musi mieć co najmniej 8 znaków', // Password must be at least 8 characters
        'error_password_mismatch' => 'Hasła nie są identyczne', // Passwords do not match
        'error_email_exists' => 'Konto z tym adresem już istnieje', // Email already registered
        'error_email_banned' => 'Zablokowaliśmy tę pocztę.',   // This mail is banned.
        'link_to_forgot' => 'Zapomniałem hasła',               // I forgot my password
        'download_client' => 'Proszę pobrać klienta pronowego dla Windows', // Download pronal client for Windows
        'download_client_android' => 'Proszę pobrać klienta pronowego dla Androida', // Download pronal client for Android
        'open_in_client' => 'Proszę otworzyć w kliencie',                // Open in client
        'forgot_title' => 'RESETOWANIE',                         // RE-SET
        'forgot_instruction' => 'Proszę podać adres e-mail. Jeśli jest na niego konto, wyślemy link do zmiany hasła.', // Give your electronic mail. If it is enlisted, a resetting link travels to it.
        'forgot_button' => 'Proszę wysłać link resetujący',           // Send resetting link
        'forgot_sent' => 'Jeśli na ten adres jest konto, link jest już w drodze. Proszę sprawdzić skrzynkę.', // If that mail is enlisted, a resetting link is on its way. Look in your inbox.
        'forgot_send_fail' => 'Nie udało się teraz wysłać listu. Proszę spróbować później.', // The letter could not leave just now. Try again later.
        'back_to_login' => 'Powrót do logowania',               // Back to log-in
        'reset_title' => 'NOWE HASŁO',                          // NEW PASS-WORD
        'reset_button' => 'Proszę zapisać i się zalogować',                    // Save & Log-in
        'reset_invalid' => 'Ten link nie działa albo już wygasł.', // This resetting link is void or has expired.
        'reset_mail_subject' => 'Prono — resetowanie hasła',  // Prono — pass-word reset
        'reset_mail_intro' => 'Ktoś poprosił o zresetowanie hasła do tego konta pronowego.', // Someone asked to reset the pass-word for this pronal account.
        'reset_mail_cta' => 'Proszę ustawić nowe hasło',                 // Set a new pass-word
        'reset_mail_ignore' => 'Jeśli ta prośba to pomyłka, proszę zignorować tę wiadomość. Proszę nie odpowiadać na ten list.', // If this was not you, pay it no mind. Do not reply to this letter.
        'identifier_placeholder' => 'Poczta elektroniczna lub P.I.-№', // Electronic Mail or P.I.-№
        'error_not_verified' => 'Pierwsze wejście jeszcze nie nastąpiło. Proszę otworzyć wysłany list.', // You have not entered the first time yet. Open the letter we sent you.
        'error_account_locked' => 'To konto jest zablokowane.',  // This account is locked.
        'enlist_check_mail' => 'Konto zostało utworzone. Wysłaliśmy list z P.I.-№ i jednorazowym kodem wejścia. Proszę go otworzyć, żeby wejść pierwszy raz.', // Account made. A letter carrying your P.I.-№ and a one-time entry code is on its way. Open it to enter the first time.
        'verify_title' => 'PIERWSZE WEJŚCIE',                   // FIRST ENTRY
        'verify_instruction' => 'Proszę przepisać z listu P.I.-№ i czteroliterowy kod.', // Reproduce your P.I.-№ and the four-letter code from the letter.
        'verify_pin_placeholder' => 'P.I.-№',                  // P.I.-№
        'verify_code_placeholder' => 'Czteroliterowy kod',       // Four-letter code
        'verify_button' => 'Proszę wejść',                             // Enter
        'verify_invalid_link' => 'Ten link wejścia jest nieważny lub wygasł.', // This entry link is void or has expired.
        'verify_burnt' => 'Zablokowane.',                        // Banned.
        'verify_mail_subject' => 'Prono — P.I.-№ i kod wejścia', // Prono — your P.I.-№ and entry code
        'verify_mail_intro' => 'Witamy. Oto klucze do nowego konta pronowego.', // Welcome. Here are the keys to your new pronal account.
        'verify_mail_pin_label' => 'P.I.-№',             // Your P.I.-№
        'verify_mail_code_label' => 'Jednorazowy kod wejścia', // Your one-time entry code
        'verify_mail_cta' => 'Proszę wejść po raz pierwszy',           // Enter for the first time
        'verify_mail_warn' => 'Proszę przepisać je dokładnie na stronie wejścia. Jeden błędny znak spali konto i zablokuje pocztę. Proszę nie odpowiadać na ten list.', // Reproduce both exactly on the entry page. One wrong stroke burns the account and locks the mail. Do not reply to this letter.
        'error_akkount_locked' => 'Þis akkount is locken.',     // Þis akkount is locken.
    ],

    'welcome' => [
        'greeting' => 'Witamy, {name}{VOC@name}',                           // Welcome, {name}
        'subtitle' => 'Proszę wybrać rozmowę z paska bocznego lub rozpocząć nową.', // Select a conversation from the sidebar or start a new one.
        'pin_label' => 'PIN: {pin}',                             // PIN: {pin}
    ],

    'friends' => [
        'title' => '{znajomy.N.NOM@friends}',                    // Friends
        'count' => '{znajomy.N.NOM@friends} ({count})',          // Friends ({count})
        'empty' => 'Brak znajomych',                             // No friends yet
        'add_button' => 'Proszę dodać {znajomy.N.ACC@target}',          // Add Friend
        'status_friends' => '{znajomy.N.NOM@pair}',           // Friends
        'status_pending' => 'Oczekujące',                       // Pending
        'status_declined' => 'Odrzucone',                        // Declined
        'status_blocked' => '{zablokowany.ADJ@blocked}',         // Blocked
        'request_pending' => 'Prośba w toku',                   // Request Pending
        'accept' => 'Proszę zaakceptować',                                  // Accept
        'decline' => 'Proszę odrzucić',                                  // Decline
        'retract' => 'Proszę wycofać',                                  // Retract
        'retract_confirm' => 'Wycofać to zaproszenie do znajomych? Przestanie obowiązywać.', // Retract this friend request? It will be withdrawn.
        'all' => '{wszyscy.DET@friends}',                        // All
        'incoming' => 'Przychodzące zaproszenie do znajomych',  // Incoming Friend Request
        'outgoing' => 'Wychodzące zaproszenie do znajomych',    // Outgoing Friend Request
        'empty_all' => 'Drakkar potrzebuje załogi.',            // A longship needs a crew.
        'empty_online' => 'W sali panuje cisza.',                // All is quiet in the hall.
        'empty_pending' => 'Kruk Prono nie ma czego nieść.',   // Prono the raven has nothing to carry.
        'empty_blocked' => '{Pan.NOM@you} nikomu nie zamyka drzwi.',         // Your door is barred to no one.
        'gather_crew' => 'Proszę zebrać załogę',                      // Gather a crew
        'error_no_request' => 'Brak oczekującej prośby do zaakceptowania', // No pending request for you to accept
        'error_not_yours' => 'To nie {Pan.GEN@you} oczekująca prośba', // Not your pending request
        'send_message' => 'Proszę wysłać wiadomość',                 // Send Message
        'ignore' => 'Proszę zignorować',                                   // Ignore
    ],

    'dms' => [
        'title' => 'Wiadomości prywatne',                      // Direct Messages
        'empty' => 'Proszę dodać znajomych, aby rozpocząć rozmowę', // Add friends to start messaging
    ],

    'servers' => [
        'title' => 'Serwery',                     // Servers
        'count' => 'Serwery ({count})',           // Servers ({count})
        'empty' => 'Proszę dołączyć do serwera lub go utworzyć', // Join or create a server
    ],

    'theatres' => [
        'title' => 'Teatry',                                // Theatres
        'count' => 'Teatry ({count})',                      // Theatres ({count})
        'empty' => 'Brak teatrów',                         // No theatres
        'role_speaker' => 'MÓWCA',                         // SPEAKER
        'role_listener' => 'SŁUCHACZ',                     // LISTENER
        'create' => 'Proszę utworzyć teatr',                        // Create Theatre
        'name_placeholder' => 'Nazwa teatru',               // Theatre name
        'add' => 'Proszę dodać słuchacza',                        // Add listener
        'settings' => 'Ustawienia teatru',                  // Theatre settings
        'leave' => 'Proszę opuścić teatr',                         // Leave theatre
        'leave_confirm' => 'Opuścić ten teatr?',          // Leave this theatre?
        'rename_prompt' => 'Nowa nazwa teatru',             // New theatre name
        'broadcast_placeholder' => 'Proszę nadawać do teatru...',  // Broadcast to the theatre...
        'send' => 'Proszę nadać',                                  // Transmit
        'no_friends_to_add' => 'Brak znajomych do dodania', // No friends to add
        'promote' => 'Proszę ustawić jako {mówca.N.ACC@target}',    // Make SPEAKER
        'demote' => 'Proszę ustawić jako {słuchacz.N.ACC@target}',  // Make LISTENER
    ],

    'generic' => [
        'cancel' => 'Proszę anulować',      // Cancel
        'yes' => 'Tak',            // Yes
        'no' => 'Nie',             // No
        'confirm' => 'Proszę potwierdzić', // Confirm
    ],

    'call' => [
        'start' => 'Proszę zadzwonić',                                   // Call
        'incoming' => 'Połączenie od {name}{GEN@name}',                  // Call from {name}
        'accept' => 'Proszę odebrać',                                   // Accept
        'decline' => 'Proszę odrzucić',                                  // Decline
        'calling' => 'Dzwonienie…',                            // Calling…
        'connecting' => 'Łączenie…',                         // Connecting…
        'failed' => 'Nie udało się połączyć (przekaźnik)',      // Could not connect (relay)
        'in_call' => 'W trakcie połączenia',                   // In call
        'mute' => 'Proszę wyciszyć',                                      // Mute
        'unmute' => 'Proszę wyłączyć wyciszenie',                       // Unmute
        'hang_up' => 'Proszę się rozłączyć',                                // Hang up
        'unavailable' => '{użytkownik.N.NOM@peer} jest offline', // User is offline
        'busy' => '{użytkownik.N.NOM@peer} jest {zajęty.ADJ@peer}', // User is busy
        'declined' => 'Połączenie odrzucone',                  // Call declined
        'ended' => 'Połączenie zakończone',                   // Call ended
        'mic_denied' => 'Brak dostępu do mikrofonu',          // Microphone access denied
        'ringing' => 'Dzwoni',                                   // Ringing
        'call_starter' => 'IP',                                  // CS
        'group_incoming' => 'Połączenie grupowe: {group}',     // Group call in {group}
        'quality_good' => 'Połączenie: {ms} ms, jest dobre',   // Connection is {ms} ms, it's good
        'quality_fair' => 'Połączenie: {ms} ms, jest przeciętne', // Connection is {ms} ms, it's fair
        'quality_poor' => 'Połączenie: {ms} ms, jest słabe',  // Connection is {ms} ms, it's poor
        'quality_bad' => 'Połączenie: {ms} ms, jest złe',     // Connection is {ms} ms, it's bad
        'menu_microphone' => 'Mikrofon',                         // Microphone
        'menu_speaker' => 'Głośnik',                           // Speaker
        'menu_noise' => 'Redukcja szumów',                      // Noise suppression
        'menu_echo' => 'Usuwanie echa',                          // Echo cancellation
        'menu_gain' => 'Automatyczne wzmocnienie',               // Auto gain
        'menu_ptt' => 'Proszę nacisnąć, aby mówić',                  // Push to talk
        'menu_sensitivity' => 'Czułość wejścia',             // Input sensitivity
        'menu_call_code' => 'Kod połączenia',                  // Call code
        'cap_screens' => 'Ekrany',                               // Screens
        'cap_programs' => 'Programy',                            // Programs
    ],

    'activity' => [
        'heading' => '{Aktywny.ADJ@name} teraz', // Now active
        'elapsed' => 'minęło',      // elapsed
        'left' => 'pozostało',       // left
        'paused' => 'Wstrzymano.',    // Paused.
        'playing' => 'Gra w',         // Playing
        'streaming' => 'Transmituje', // Streaming
        'listening' => 'Słucha',     // Listening
        'watching' => 'Ogląda',      // Watching
        'competing' => 'Rywalizuje',  // Competing
        'listening_to' => 'Słucha',
        'competing_in' => 'Rywalizuje w',
    ],

    'chat' => [
        'input_placeholder' => 'Proszę napisać wiadomość...',          // Type a message...
        'filelarge' => 'Plik nr {n} jest za duży, nie da się go wysłać.', // File No. {n} is too big, can not up-load.
        'attachment_load_failed' => 'Nie udało się wczytać załącznika', // Attachment could not be loaded
        'previewuploadattachment' => 'Wysyłanie {percentage} %', // Up-loading {percentage} %
        'listener_notice' => 'Jest {Pan.NOM@you} {słuchacz.N.INS@you}',    // You are a LISTENER
        'edited' => '(edytowano)',                               // (edited)
        'untrusten_media' => 'Niezaufane multimedia — proszę kliknąć, aby załadować', // Untrusted media — click to load
        'untrusten_media_confirm' => 'Na pewno? Spowoduje to załadowanie multimediów bezpośrednio ze źródła, które zobaczy {Pan.GEN@you} adres IP.', // Are you sure? This loads the media straight from its source, which will see your IP address.
        'is_typing' => 'pisze...',                               // is typing...
        'are_typing' => 'piszą...',                             // are typing...
        'replying_to' => 'Odpowiedź do',                        // Replying to
        'like' => 'Proszę polubić',                                       // Like
        'paste_too_long_as_file' => 'Ta wiadomość nie zmieści się na czacie. Wysłać ją jako plik?', // This message is too long for chat. Would you like to send it as a file instead ?
        'reply' => 'Proszę odpowiedzieć',                                  // Reply
        'edit' => 'Proszę edytować',                                      // Edit
        'delete' => 'Proszę usunąć',                                     // Delete
        'copy' => 'Proszę skopiować',                                      // Copy
        'copy_raw' => 'Proszę skopiować surowy',                           // Copy raw
        'remove_like' => 'Proszę usunąć polubienie',                     // Remove like
        'remove_likes' => 'Proszę usunąć polubienia',                    // Remove likes
        'cut' => 'Proszę wyciąć',                                       // Cut
        'paste' => 'Proszę wkleić',                                      // Paste
        'copy_image' => 'Proszę skopiować obraz',                          // Copy image
        'copied' => 'Skopiowano',                                // Copied
        'morethan10items' => 'Nie może {Pan.NOM@you} dołączyć więcej niż 10 plików.', // You can not embed more than 10 files !
        'editing_message' => 'Edytowanie wiadomości',           // Editing Message
        'editing_with_attachment_error' => 'W trakcie edycji nie doda {Pan.NOM@you} załączników', // Attachments cannot be added while editing
        'overlayupload' => 'Proszę upuścić, aby dołączyć plik',      // Stop dragging to embed the file
        'unknown' => 'Nieznany',                                 // Unknown
        'said' => 'powiedział',                                 // said
        'reply_said' => '{actor} {powiedział.V.PST@actor} :',   // {actor} said :
        'reply_media' => '{actor} {wysłał.V.PST@actor} {kind} o {time}', // {actor}’s sent {kind} at {time}
        'reply_attachment' => '{actor} {wysłał.V.PST@actor} załącznik o {time}', // {actor}’s sent attachment at {time}
        'reply_unavailable' => 'Oryginalna wiadomość niedostępna', // Original message unavailable
        'reply_far' => 'Za daleko w górę czatu. Proszę kliknąć, aby tam przejść.', // Too far up the chat. Click to go there.
        'media_image' => 'obraz',                                // image
        'media_video' => 'wideo',                                // video
        'media_audio' => 'audio',                                // audio
        'media_file' => 'plik',                                  // file
        'download' => 'Proszę kliknąć, aby pobrać przesłany plik',    // Click to Down-load the Up-loaded file
        'v31np_count' => '{n} {plik.N@n} @ {size} KB',           // {n} {file.N@n} @ {size} KB
        'v31np_item' => '{name} @ {size} KB',                    // {name} @ {size} KB
        'create_group' => 'Proszę utworzyć grupę',                      // Create Group
        'add_to_group' => 'Proszę dodać do grupy',                      // Add to Group
        'likes' => 'Polubienia',                                 // Likes
        'new_message_scroll_klick' => '{n} {nowy.ADJ@n} {wiadomość.N@n}', // {n} new {message.N@n}
        'liked_attachment' => 'Załącznik @ {time}',            // Attachment @ {time}
        'no_likes' => 'Brak polubionych wiadomości',            // No liked messages
        'group_settings' => 'Ustawienia grupy',                  // Group Settings
        'leave_group' => 'Proszę opuścić grupę',                       // Leave Group
        'leave_confirm' => 'Opuścić tę grupę?',              // Leave this group?
        'go_to_latest' => 'Proszę kliknąć, aby przejść do najnowszej wiadomości', // Click to go back to Latest chat
        'empty' => 'Brak wiadomości. Proszę coś napisać, aby rozpocząć.', // No messages yet. Say something to get started.
        'start_dm' => 'To początek historii {Pan.GEN@you} wiadomości prywatnych z {name}{INS@name}.', // This is the beginning of your direct message history with {name}.
        'start_group' => 'Witamy na początku grupy {name}.',     // Welcome to the beginning of the {name} group.
        'start_channel' => 'Witamy na początku kanału {name}.', // Welcome to the beginning of the {name} channel.
        'load_failed' => 'Nie udało się wczytać wiadomości. Proszę kliknąć, aby spróbować ponownie.', // Could not load messages. Click to retry.
        'send_failed' => 'Nie udało się wysłać wiadomości. Proszę przytrzymać, aby spróbować ponownie.', // Failed to send message. Hold to retry.
        'resend' => 'Proszę wysłać ponownie',                          // Resend message
        'send_refused' => 'Nie udało się dostarczyć wiadomości. Możliwe powody: nie ma {Pan.NOM@you} z {adresat.N.INS@peer} wspólnego serwera, ma {Pan.NOM@you} tam wyłączone wiadomości prywatne, {adresat.N.NOM@peer} przyjmuje je tylko od znajomych albo {Pan.ACC@you} blokuje.', // Your message could not be delivered because you don't share a server with the recipient or you disabled direct messages on your shared server, recipient is only accepting direct messages from friends, or you were blocked by the recipient.
        'send_rate_limited' => 'Wysyła {Pan.NOM@you} wiadomości zbyt szybko!', // You're sending messages too quickly!
        'send_too_long' => 'Proszę skrócić wiadomość. Z szacunku dla innych limit to {n} {znak.N@n}.', // Please make your message shorter. We've set the limit at {n} {character.N@n} to be courteous to others.
    ],

    'search' => [
        'title' => 'Proszę wyszukać',                                     // Search
        'dm_with' => 'Proszę wyszukać w wiadomościach z {name}{INS@name}',         // Search DM with {name}
        'in' => 'Proszę wyszukać w {name}',                               // Search in {name}
        'filter_from' => 'od',                                   // from
        'filter_mentions' => 'wspomina',                         // mentions
        'filter_has' => 'zawiera',                               // has
        'answer_user' => 'użytkownik',                          // user
        'answer_has' => 'link, osadzenie lub plik',              // link, embed or file
        'has_link' => 'link',                                    // link
        'has_embed' => 'osadzenie',                              // embed
        'has_file' => 'plik',                                    // file
        'has_video' => 'wideo',                                  // video
        'has_image' => 'obraz',                                  // image
        'has_sound' => 'dźwięk',                               // sound
        'header_options' => 'Opcje wyszukiwania',                // Search Options
        'header_from' => 'Od użytkownika',                      // From User
        'header_mentions' => 'Wspomina użytkownika',            // Mentions User
        'header_has' => 'Wiadomość zawiera',                   // Message Contains
        'header_history' => 'Historia',                          // History
        'clear_history' => 'Proszę wyczyścić historię wyszukiwania',   // Clear Search History
        'no_results' => 'Szukaliśmy wszędzie. Niestety, nie ma żadnych wyników.', // We searched far and wide. Unfortunately, no results were found.
        'error' => 'Kurczę, upuściliśmy lupę. Eee… spróbuje {Pan.NOM@you} wyszukać jeszcze raz?', // Crap, we dropped the magnifying glass. Uh… can you try searching again?
    ],

    'profile' => [
        'details' => 'Szczegóły profilu',                      // Profile details
        'pin_label' => 'PIN: {pin}',                             // PIN: {pin}
        'message_button' => 'Wiadomość',                       // Message
        'block_button' => 'Proszę zablokować',                            // Block
        'unblock_button' => 'Proszę odblokować',                          // Unblock
        'block_confirm' => 'Zablokować tego użytkownika?',     // Block this user?
        'shared_friends' => '{wspólny.ADJ@shared} {znajomy.N.NOM.LOW@shared}', // Shared Friends
        'shared_servers' => 'Wspólne serwery',                  // Shared Servers
        'shared_theatres' => 'Wspólne teatry',                  // Shared Theatres
        'no_shared_friends' => 'Brak wspólnych znajomych',      // No shared friends
        'no_shared_servers' => 'Brak wspólnych serwerów',      // No shared servers
        'no_shared_theatres' => 'Brak wspólnych teatrów',      // No shared theatres
    ],

    'settings' => [
        'title' => 'Ustawienia',                                 // Settings
        'account_section' => 'Konto',                            // Account & Security
        'session_section' => 'Sesja',                            // Session
        'images_section' => 'Obrazy',                            // Images
        'profile_section' => 'Profil',                           // Profile
        'description' => 'Opis',                                 // Description
        'description_placeholder' => 'Proszę napisać coś o sobie…',   // Write something about yourself…
        'description_preview' => 'Podgląd',                     // Preview
        'preview_profile' => 'Profil',                           // Profile
        'preview_friend' => 'Lista znajomych',                   // Friend list
        'preview_speaker' => '{mówca.N.NOM@you} teatru',        // Theatre speaker
        'preview_chat' => 'Wiadomość czatu',                   // Chat message
        'language' => 'Język',                                  // Language
        'lang_auto' => 'Automatycznie',                          // Automatic
        'seperator' => 'Separator',
        'sex' => 'Płeć',
        'sex_female' => 'K',
        'sex_male' => 'M',
        'dm' => 'Tryb ciemny',                                   // Dark Mode
        'appearance' => 'Wygląd',                               // Appearance
        'theme' => 'Motyw',                                      // Theme
        'theme_light' => 'Jasny',                                // Light
        'theme_dark' => 'Ciemny',                                // Dark
        'theme_amoled' => 'AMOLED',                              // AMOLED
        'theme_custom' => 'Własny',                             // Custom
        'fonts_reading' => 'Czcionki i czytanie',                // Fonts & reading
        'font_size' => 'Rozmiar czcionki',                       // Font size
        'message_spacing' => 'Odstępy między wiadomościami',  // Message spacing
        'line_height' => 'Wysokość wiersza',                   // Line height
        'letter_spacing' => 'Odstępy między literami',         // Letter spacing
        'chat_group' => 'Czat',                                  // Chat
        'emoji_convert' => 'Proszę zamieniać tekst na emoji',           // Convert text to emoji
        'v31np_down' => 'Proszę otwierać .v31np w dół',               // Open .v31np downwards
        'show_blocked' => 'Proszę pokazywać zablokowane wiadomości',     // Show blocked messages
        'storage' => 'Pamięć',                                 // Storage
        'storage_device' => 'Prono zajmuje {p} tego urządzenia', // Prono uses {p} of this device
        'storage_videos' => 'Filmy',                             // Videos
        'storage_photos' => 'Zdjęcia',                          // Photos
        'storage_files' => 'Pliki',                              // Files
        'storage_packs' => 'Paczki',                             // Packs
        'storage_pfps' => 'Zdjęcia profilowe',                  // Profile photos
        'storage_gifs' => 'GIF-y i emoji',                       // GIFs & emojis
        'storage_mesh' => 'Przenoszone w sieci mesh',            // Mesh carry
        'storage_messages' => 'Wiadomości',                     // Messages
        'storage_other' => 'Inne',                               // Other
        'storage_autodelete' => 'Proszę automatycznie usuwać multimedia z pamięci podręcznej', // Auto-delete cached media
        'storage_direct' => 'Prywatne',                          // Direct
        'storage_groups' => 'Grupy',                             // Groups
        'storage_servers' => 'Serwery',                          // Servers
        'storage_cap' => 'Maksymalny rozmiar pamięci podręcznej', // Maximum cache size
        'storage_on_device' => 'Na tym urządzeniu',             // On this device
        'storage_chat_days' => 'Proszę usuwać czaty nieotwierane przez', // Drop chats unopened for
        'storage_chat_msgs' => 'Liczba wiadomości zachowywanych w czacie', // Messages kept per chat
        'storage_gif_history' => 'Historia GIF-ów',             // GIF history
        'storage_gif_searches' => 'Zachowywane wyszukiwania GIF-ów', // GIF searches kept
        'storage_emoji_days' => 'Zakres ostatnich emoji',        // Recent emojis span
        'storage_embeds' => 'Podglądy linków',                 // Link previews
        'storage_avatars' => 'Zdjęcia profilowe innych',        // Profile photos of others
        'storage_my_pfps' => 'Moje stare zdjęcia profilowe',    // My old profile photos
        'storage_chats' => 'Czaty',                              // Chats
        'storage_media' => 'Multimedia',                         // Media
        'storage_audio' => 'Audio',                              // Audio
        'storage_size' => 'Rozmiar',                             // Size
        'storage_date' => 'Data',                                // Date
        'storage_large' => '> 5 MB',                             // > 5 MB
        'step_day' => '1 dzień',                                // 1 day
        'step_week' => '1 tydzień',                             // 1 week
        'step_month' => '1 miesiąc',                            // 1 month
        'step_months' => '{n} {miesiąc.N@n}',                   // {n} {month.N@n}
        'step_days' => '{n} {dzień.N@n}',                       // {n} {day.N@n}
        'step_year' => '1 rok',                                  // 1 year
        'step_never' => 'Nigdy',                                 // Never
        'step_all' => 'Wszystko',                                // All
        'step_last' => 'Ostatnie {n}',                           // Last {n}
        'overlay_position' => 'Położenie nakładki',           // Overlay position
        'pangram_1' => 'Pchnąć w tę łódź jeża lub ośm skrzyń fig.', // The quick brown fox jumps over the lazy dog.
        'pangram_2' => 'Zażółć gęślą jaźń, popchnij też fiskusowi bryłę dymu.', // Pack my box with five dozen liquor jugs.
        'pangram_3' => 'Mężny bądź, chroń pułk twój i sześć flag.', // How vexingly quick daft zebras jump!
        'pangram_4' => 'Jeżu klątw, spłódź Finom część gry hańb!', // Sphinx of black quartz, judge my vow.
        'pangram_5' => 'Pójdźże, kiń tę chmurność w głąb flaszy!', // The five boxing wizards jump quickly.
        'pangram_6' => 'Filmuj rzeź żądań, pość, gnęb chłystków!', // Jackdaws love my big sphinx of quartz.
        'pangram_7' => 'Stróż pchnął kość w quiz gędźb vel fax myjń.', // Waltz, bad nymph, for quick jigs vex.
        'pangram_8' => 'Pójdź w loch zbić małżeńską gęś futryn!', // Bright vixens jump; dozy fowl quack.
        'pangram_9' => 'Dość błazeństw, żrą mój pęk luźnych fig.', // Quick zephyrs blow, vexing daft Jim.
        'pangram_10' => 'Dość gróźb fuzją, klnę, pych i małżeństw!', // Mr. Jock, TV quiz PhD, bags few lynx.
        'rich_presence' => 'Zezwolić na rozbudowaną obecność?', // Allow rich presence?
        'close' => 'Proszę zamknąć',                                    // Close
        'your_pin' => '{Pan.GEN@you} PIN',                               // Your PIN
        'your_pin_warn' => '{Pan.GEN@you} PIN jest prywatnym identyfikatorem. Proszę udostępniać go tylko zaufanym osobom.', // Your PIN is a private identifier. Share only with trusted sources.
        'display_name' => 'Nazwa wyświetlana',                  // Display Name
        'change_name' => 'Proszę zmienić nazwę',                        // Change Name
        'localsettings' => 'Ustawienia regionalne',              // Locale
        'change_password' => 'Proszę zmienić hasło',                    // Change Password
        'current_password' => 'Aktualne hasło',                 // Current Password
        'new_password' => 'Nowe hasło',                         // New Password
        'confirm_password' => 'Proszę potwierdzić hasło',               // Confirm Password
        'avatar' => 'Awatar',                                    // Avatar
        'ambiance' => 'Obraz tła',                              // Ambiance Image
        'upload_avatar' => 'Proszę przesłać awatar',                   // Upload Avatar
        'upload_ambiance' => 'Proszę przesłać tło',                   // Upload Ambiance
        'max_size' => 'Maks. 500 KB',                            // Max 500 KB
        'logout' => 'Proszę się wylogować',                                   // Logout
        'logout_desc' => 'Proszę zakończyć bieżącą sesję',           // End your current session
        'save' => 'Proszę zapisać',                                      // Save
        'saved' => 'Zapisano',                                   // Saved
        'error_name_taken' => 'Nazwa jest już zajęta',         // Name already taken
        'error_wrong_password' => 'Nieprawidłowe hasło',       // Wrong password
        'error_file_too_large' => 'Plik jest za duży (maks. 500 KB)', // File too large (max 500 KB)
        'error_invalid_file' => 'Nieprawidłowy typ pliku',      // Invalid file type
        'notifications' => 'Powiadomienia',                      // Notifications
        'global_mute' => 'Globalne wyciszenie',                  // Global Mute
        'notification_types' => 'Typy powiadomień',             // Notification Types
        'friend_requests' => 'Zaproszenia do znajomych',         // Friend Requests
        'muting_settings' => 'Ustawienia wyciszania',            // Muting Settings
        'friend_mute' => 'Wyciszenie powiadomień o zaproszeniach do znajomych', // Friend request notification mute
        'friend_change_mute' => 'Wyciszenie powiadomień o zmianach wśród znajomych', // Friend change notification mute
        'message_mute' => 'Wyciszenie powiadomień o wiadomościach', // Message notification mute
        'call_mute' => 'Wyciszenie powiadomień o połączeniach', // Call notification mute
        'friend_changes' => 'Znajomy zaakceptowany lub usunięty', // Friend accepted or removed
        'direct_messages' => 'Wiadomości prywatne',             // Direct Messages
        'server_mentions' => 'Wzmianki',                         // Mentions
        'mention_mute_prompt' => 'Wyciszenie powiadomień o wzmiankach', // Mention notification mute
        'lock_preview' => 'Podgląd na ekranie blokady',         // Lock screen preview
        'lock_full' => 'Proszę pokazywać nadawcę i wiadomość',         // Show sender and message
        'lock_sender' => 'Proszę pokazywać tylko nadawcę',               // Show sender only
        'lock_none' => 'Proszę niczego nie pokazywać',                    // Show nothing
        'account_settings' => 'USTAWIENIA KONTA',                // ACCOUNT SETTINGS
        'current_email' => 'Aktualny adres e-mail',              // Current Electronic Mail
        'friend_request_filtering' => 'Filtrowanie zaproszeń',  // Friend Request Filtering
        'filter_everyone' => 'Wszyscy',                          // Everyone
        'filter_fof' => 'Tylko znajomi znajomych',               // Only friends of friends
        'dm_permissions' => 'Uprawnienia wiadomości prywatnych', // Direct Message Permissions
        'dm_server_members' => 'Proszę zezwalać na wiadomości od członków serwera', // Allow DMs from Server Members
        'dm_theatre_speakers' => 'Proszę zezwalać na wiadomości od mówców', // Allow DMs from Theatre speakers
        'dm_theatre_listeners' => 'Proszę zezwalać na wiadomości od słuchaczy', // Allow DMs from Theatre listeners
        'dm_groups' => 'Proszę zezwalać na wiadomości od grup',        // Allow DMs from groups
        'dm_strangers' => 'Proszę zezwalać na wiadomości prywatne od nieznajomych', // Allow DMs from strangers
        'can_be_callen_by' => 'Uprawnienia czatu głosowego',    // Voice Chat Permissions
        'vc_server_members' => 'Proszę zezwalać na czaty głosowe od członków serwera', // Allow Voice Chats from Server Members
        'vc_theatre_speakers' => 'Proszę zezwalać na czaty głosowe od mówców teatru', // Allow Voice Chats from Theatre speakers
        'vc_theatre_listeners' => 'Proszę zezwalać na czaty głosowe od słuchaczy teatru', // Allow Voice Chats from Theatre listeners
        'vc_groups' => 'Proszę zezwalać na czaty głosowe od grup',     // Allow Voice Chats from groups
        'vc_strangers' => 'Proszę zezwalać na czaty głosowe od nieznajomych', // Allow Voice Chats from strangers
        'chat_settings' => 'Ustawienia czatu',                   // Chat Settings
        'split_text_prompt' => 'Proszę dzielić długie wiadomości',      // Split long messages
        'setting_apperance' => 'Proszę pokazać wszystkie ustawienia na jednej stronie', // Show all settings on one page
        'junicode_show_prompt' => 'Proszę używać wersji strony z szeryfami', // Use the serif version of the website
        'maru_marks' => 'Proszę używać wersji maru',                   // Use the maru versions
        'off_set' => 'Przesunięcie czasu',                      // Time offset
        'day_time_saving' => 'Czas letni',                       // Daylight saving time
        'session_management' => 'Zarządzanie sesjami',          // Session Management
        'log_all_out' => 'PROSZĘ WYLOGOWAĆ WSZYSTKIE SESJE',              // LOG ALL OUT [ END ALL SESSIONS ]
        'devices_section' => 'Urządzenia',                      // Devices
        'this_device' => 'To urządzenie',                       // This device
        'log_out_device' => 'Proszę się wylogować',                           // Log out
        'devices_empty' => 'Brak aktywnych urządzeń',          // No active devices
        'view_people' => 'Proszę pokazać członków',                    // Show members
        'delete_account' => 'Proszę usunąć konto',                       // Delete account
        'node_section' => 'Węzeł',                             // Node
        'node_carry' => 'Proszę przenosić dla innych',                   // Carry for others
        'node_cap' => 'Miejsce na przenoszone pakiety',          // Storage for carried packets
        'node_links' => 'Łącza',                               // Links
        'node_lan' => 'Ta sama sieć',                           // Same network
        'node_radio' => 'Bluetooth i Wi-Fi Direct',              // Bluetooth and Wi-Fi Direct
        'node_internet' => 'Internet',                           // Internet
        'node_order' => 'Kolejność wysyłania',                // Send order
        'node_order_api1' => 'Najpierw API1',                    // API1 first
        'node_order_mesh' => 'Najpierw od węzła do węzła',   // Node to node first
        'delete_account_confirm' => 'Osierocić to konto? Wymażemy {Pan.GEN@you} nazwę, pocztę i zdjęcia i nie da się ich odzyskać. {Pan.GEN@you} wiadomości zostaną i będą należeć do {anonimowy.ADJ.GEN@you} sieroty. Na pewno?', // Orphan this account? Your name, mail and pictures are erased and cannot be recovered. Your messages remain, attributed to an anonymous orphan. Are you sure?
    ],

    'mesh' => [
        'prompt_text' => 'Sieć pronowa poprawiła wiadomości lub członków, których {Pan.NOM@you} już {widział.V.PST@you}.', // The pronal network has corrected messages or members you have already seen.
        'prompt_now' => 'Proszę poprawić teraz',                          // Correct now
        'prompt_later' => 'Później',                           // Later
    ],

    'groups' => [
        'title' => 'Grupy',               // Groups
        'count' => 'Grupy ({count})',     // Groups ({count})
        'empty' => 'Brak grup',           // No groups yet
        'group_of' => 'Grupa: {names}',   // Group of : {names}
        'create' => 'Proszę podać nazwę grupy', // Enter a name for the group
    ],

    'status' => [
        'online' => 'Online',           // Online
        'away' => 'Zaraz wracam',       // Away
        'dnd' => 'Nie przeszkadzać',   // Do Not Disturb
        'offline' => 'Offline',         // Offline
        'set_status' => 'Proszę ustawić status', // Set Status
    ],

    'notifications' => [
        'title' => 'Powiadomienia',                              // Notifications
        'empty' => 'Brak powiadomień',                          // No notifications
        'friend_request' => '{name} {wysłał.V.PST@name} {Pan.DAT@you} zaproszenie do znajomych', // {name} sent you a friend request
        'friend_accept' => 'Jest {Pan.NOM@you} teraz {znajomym.N@you} {name}{GEN@name}', // You are now friends with {name}
        'friend_remove' => '{name} {usun.V.PST@name} {Pan.ACC@you} ze znajomych', // {name} removed you as a friend
        'mention' => '{name} {wspomniał.V.PST@name} o {Pan.LOC@you}',   // {name} mentioned you
        'server_invite' => '{name} {zaprosił.V.PST@name} {Pan.ACC@you} do {server}', // {name} invited you to {server}
        'mark_read' => 'Proszę oznaczyć jako przeczytane',                // Mark as read
        'clear_all' => 'Proszę wyczyścić wszystko',                     // Clear all
        'as_of' => 'Na dzień {date}',                           // As of {date}
        'channel_messages' => 'Wiadomości',                     // Messages
        'channel_calls' => 'Połączenia',                       // Calls
        'channel_service' => 'Połączenie w tle',               // Background connection
        'service_text' => 'Odbieranie powiadomień',             // Receiving notifications
    ],

    'add_friend' => [
        'placeholder' => 'nazwa#1234',                           // username#1234
        'button' => 'Proszę dodać',                                     // Add
        'success' => 'Wysłano zaproszenie do znajomych',        // Friend request sent
        'error_not_found' => 'Nie znaleziono użytkownika',      // User not found
        'error_invalid_format' => 'Proszę użyć formatu: nazwa#1234',   // Use format: username#1234
        'error_self' => 'Nie może {Pan.NOM@you} dodać {samego.ADJ@you} siebie', // Cannot add yourself
        'error_already_friends' => 'Są już Państwo znajomymi',  // Already friends
        'error_pending' => 'Prośba w toku',                     // Request pending
        'error_blocked' => 'Zablokowano',                        // Blocked
        'error_system' => 'Nie można dodać systemu do znajomych', // Cannot friend system
        'error_other' => 'Hm, nie udało się. Proszę sprawdzić, czy wielkość liter, pisownia, spacje i liczby się zgadzają.', // Hm, didn't work. Double check that the capitalization, spelling, any spaces, and numbers are correct.
    ],

    'hover_profile' => [
        'settings' => 'Ustawienia',        // Settings
        'set_status' => 'Proszę ustawić status',    // Set Status
        'view_profile' => 'Proszę zobaczyć profil', // View Profile
    ],

    'recent' => [
        'title' => 'Ostatnie rozmowy', // Recent Conversations
        'empty' => 'Brak rozmów',     // No conversations yet
    ],

    'people' => [
        'title' => 'Ludzie i serwery', // People & Servers
    ],

    'action_menu' => [
        'open_profile' => 'Proszę otworzyć profil',                      // Open profile
        'read_all' => 'Proszę oznaczyć jako przeczytane',                 // Read all
        'silence' => 'Proszę wyciszyć',                                   // Silence
        'unsilence' => 'Proszę wyłączyć wyciszenie',                    // Unsilence
        'pin' => 'Proszę przypiąć',                                     // Pin
        'unpin' => 'Proszę odpiąć',                                    // Unpin
        'close' => 'Proszę zamknąć',                                    // Close
        'remove_friend' => 'Proszę usunąć {znajomy.N.ACC@target}',       // Remove Friend
        'leave_group' => 'Proszę opuścić grupę',                       // Leave group
        'remove_from_group' => 'Proszę usunąć z grupy',                  // Remove from group
        'set_owner' => 'Proszę ustawić {właściciel.N.ACC@target}',      // Make owner
        'set_owner_confirm' => 'Uczynić tę osobę {właściciel.N@target}? Przekaże {Pan.NOM@you} swoje prawa {właściciel.N.GEN@you}.', // Make this person the owner? You will hand over your owner rights.
        'remove_from_group_confirm' => 'Usunąć tę osobę z grupy?', // Remove this person from the group?
        'block_confirm' => 'Zablokować {ten.DET.ACC@target} {użytkownik.N.ACC@target}? Nie będą się już Państwo nawzajem widzieć.', // Block this user? You will no longer see each other.
    ],

    'system' => [
        'member_add' => '{actor} {dodał.V.PST@actor} {target}{ACC@target}', // {actor} added {target}
        'member_remove' => '{actor} {usun.V.PST@actor} {target}{ACC@target}', // {actor} removed {target}
        'member_leave' => '{actor} {opuścił.V.PST@actor} grupę', // {actor} left
        'member_join' => '{actor} {dołączył.V.PST@actor}',    // {actor} joined
        'call' => '{actor} {rozpocz.V.PST@actor} połączenie, które trwało {duration}', // {actor} started a call that lasted {duration}
        'call_missed' => 'Nieodebrane połączenie od {actor}{GEN@actor}',  // You missed a call from {actor}
        'group_rename' => '{actor} {nazwał.V.PST@actor} grupę « {name} »', // {actor} named the group « {name} »
        'group_icon' => '{actor} {zmienił.V.PST@actor} ikonę grupy', // {actor} changed the group icon
        'group_create' => '{actor} {utworzył.V.PST@actor} grupę', // {actor} created the group
        'owner_change' => '{target} jest teraz {właściciel.N@target}', // {target} is now the owner
        'friend' => '{actor} i {target} są teraz znajomymi',    // {actor} and {target} are now friends
        'like' => '{actor} {polubił.V.PST@actor} {n} {wiadomość.N@n}', // {actor} liked {n} {message.N@n}
    ],

    'emoji' => [
        'search' => 'PROSZĘ WYSZUKAĆ EMOJI...',         // SEARCH EMOJIS...
        'not_found' => 'NIE ZNALEZIONO EMOJI', // NO EMOJIS FOUND
        'recents' => 'OSTATNIE EMOJI',         // RECENT EMOJIS
        'smileys' => 'BUŹKI I EMOCJE',        // SMILEYS AND EMOTION
        'people' => 'LUDZIE I CIAŁO',         // PEOPLE AND BODY
        'animals' => 'ZWIERZĘTA I NATURA',    // ANIMALS AND NATURE
        'food' => 'JEDZENIE I NAPOJE',         // FOOD AND DRINK
        'activities' => 'AKTYWNOŚCI',         // ACTIVITIES
        'travel' => 'PODRÓŻE I MIEJSCA',     // TRAVEL & PLACES
        'objects' => 'PRZEDMIOTY',             // OBJECTS
        'symbols' => 'SYMBOLE',                // SYMBOLS
        'flags' => 'FLAGI',                    // FLAGS
        'custom' => 'WŁASNE',                 // CUSTOM
        'user' => '{PAN.GEN@you} EMOJI',               // YOUR EMOJIS
        'tabs_emojis' => 'EMOJI',              // EMOJIS
        'tabs_gifs' => 'GIF-Y',                // GIFS
    ],

    'gif' => [
        'tab_history' => 'HISTORIA',                 // HISTORY
        'tab_liked' => 'POLUBIONE',                  // LIKED
        'tab_tenor' => 'GIF-Y',                      // GIFS
        'search' => 'PROSZĘ WYSZUKAĆ GIF-Y...',             // SEARCH GIFS...
        'loading' => 'Ładowanie...',                // Loading...
        'error' => 'Nie można załadować GIF-ów', // Could not load GIFs
        'empty' => 'Tu jeszcze nic nie ma',          // Nothing here yet
        'powered_by' => 'Obsługiwane przez KLIPY',  // Powered by KLIPY
    ],

    'crop' => [
        'title' => 'Proszę dostosować obraz',                             // Adjust image
        'apply' => 'Proszę zastosować',                                   // Apply
        'cancel' => 'Proszę anulować',                                    // Cancel
        'reset' => 'Proszę zresetować',                                    // Reset
        'zoom' => 'Powiększenie',                               // Zoom
        'trim' => 'Proszę przyciąć',                                    // Trim
        'processing' => 'Przetwarzanie…',                      // Processing…
        'drag_hint' => 'Proszę przeciągnąć, aby zmienić położenie · przewinąć, aby powiększyć', // Drag to reposition · scroll to zoom
    ],

    'viewer' => [
        'close' => 'Proszę zamknąć',                   // Close
        'download' => 'Proszę pobrać',                // Download
        'open_original' => 'Proszę otworzyć oryginał', // Open original
    ],

    'image' => [
        'change' => 'Proszę zmienić',             // Change
        'view' => 'Proszę zobaczyć',               // View
        'revert' => 'Proszę przywrócić',         // Revert
        'uploading' => 'Przesyłanie…', // Uploading…
    ],

    'errors' => [
        'unauthorized' => 'Brak autoryzacji',              // Unauthorized
        'invalid_pin' => 'Nieprawidłowy PIN',             // Invalid PIN
        'user_not_found' => 'Nie znaleziono użytkownika', // User not found
        'talk_not_found' => 'Nie znaleziono rozmowy',      // Talk not found
        'invalid_talk' => 'Nieprawidłowa rozmowa',        // Invalid talk
        'access_denied' => 'Odmowa dostępu',              // Access denied
    ],

    'names' => [
        'cases' => 'ACC GEN INS VOC',
        'join' => '-',
        'compound' => ['ACC' => '1', 'GEN' => '1', 'INS' => '1', 'VOC' => '1'],
        'plural' => ['2' => 'PAUC', '3' => 'PAUC', '4' => 'PAUC', '12' => 'PL', '13' => 'PL', '14' => 'PL', '=1' => 'SG', 'other' => 'PL'],
        'decline' => [
            '1' => ['only' => 'FEM', 'end' => 'ska', 'ACC' => 'ską', 'GEN' => 'skiej', 'INS' => 'ską'],
            '2' => ['only' => 'FEM', 'end' => 'cka', 'ACC' => 'cką', 'GEN' => 'ckiej', 'INS' => 'cką'],
            '3' => ['only' => 'FEM', 'end' => 'dzka', 'ACC' => 'dzką', 'GEN' => 'dzkiej', 'INS' => 'dzką'],
            '4' => ['after' => 'sczn', 'end' => 'ia', 'ACC' => 'ię', 'GEN' => 'i', 'INS' => 'ią', 'VOC' => 'iu'],
            '5' => ['end' => 'ia', 'ACC' => 'ię', 'GEN' => 'ii', 'INS' => 'ią', 'VOC' => 'io'],
            '6' => ['after' => 'aeoóuy', 'end' => 'ja', 'ACC' => 'ję', 'GEN' => 'i', 'INS' => 'ją', 'VOC' => 'jo'],
            '7' => ['end' => 'ja', 'ACC' => 'ję', 'GEN' => 'ji', 'INS' => 'ją', 'VOC' => 'jo'],
            '8' => ['end' => 'la', 'ACC' => 'lę', 'GEN' => 'li', 'INS' => 'lą', 'VOC' => 'lo'],
            '9' => ['end' => 'ka', 'ACC' => 'kę', 'GEN' => 'ki', 'INS' => 'ką', 'VOC' => 'ko'],
            '10' => ['end' => 'ga', 'ACC' => 'gę', 'GEN' => 'gi', 'INS' => 'gą', 'VOC' => 'go'],
            '11' => ['after' => 'eou', 'end' => 'a', 'ACC' => 'ę', 'GEN' => 'i', 'INS' => 'ą', 'VOC' => 'o'],
            '12' => ['end' => 'a', 'ACC' => 'ę', 'GEN' => 'y', 'INS' => 'ą', 'VOC' => 'o'],
            '13' => ['only' => 'MASC', 'end' => 'i', 'ACC' => 'iego', 'GEN' => 'iego', 'INS' => 'im'],
            '14' => ['only' => 'MASC', 'after' => 'aeou', 'end' => 'y', 'ACC' => 'ya', 'GEN' => 'ya', 'INS' => 'yem', 'VOC' => 'yu'],
            '15' => ['only' => 'MASC', 'end' => 'rzy', 'ACC' => 'rzego', 'GEN' => 'rzego', 'INS' => 'rzym'],
            '16' => ['only' => 'MASC', 'end' => 'czy', 'ACC' => 'czego', 'GEN' => 'czego', 'INS' => 'czym'],
            '17' => ['only' => 'MASC', 'end' => 'szy', 'ACC' => 'szego', 'GEN' => 'szego', 'INS' => 'szym'],
            '18' => ['only' => 'MASC', 'end' => 'dzy', 'ACC' => 'dzego', 'GEN' => 'dzego', 'INS' => 'dzym'],
            '19' => ['only' => 'MASC', 'end' => 'ży', 'ACC' => 'żego', 'GEN' => 'żego', 'INS' => 'żym'],
            '20' => ['only' => 'MASC', 'end' => 'cy', 'ACC' => 'cego', 'GEN' => 'cego', 'INS' => 'cym'],
            '21' => ['only' => 'MASC', 'after' => 'bcćdfghjklłmnńpqrsśtvwxzźż', 'end' => 'y', 'ACC' => 'y-ego', 'GEN' => 'y-ego', 'INS' => 'ym'],
            '22' => ['only' => 'MASC', 'end' => 'e', 'ACC' => 'e-a', 'GEN' => 'e-a', 'INS' => 'e-em', 'VOC' => 'e-u'],
            '23' => ['only' => 'MASC', 'end' => 'szko', 'ACC' => 'szkę', 'GEN' => 'szki', 'INS' => 'szką'],
            '24' => ['only' => 'MASC', 'end' => 'czko', 'ACC' => 'czkę', 'GEN' => 'czki', 'INS' => 'czką'],
            '25' => ['only' => 'MASC', 'end' => 'śko', 'ACC' => 'śkę', 'GEN' => 'śki', 'INS' => 'śką'],
            '26' => ['only' => 'MASC', 'end' => 'żko', 'ACC' => 'żkę', 'GEN' => 'żki', 'INS' => 'żką'],
            '27' => ['only' => 'MASC', 'end' => 'ko', 'ACC' => 'ka', 'GEN' => 'ka', 'INS' => 'kiem'],
            '28' => ['only' => 'MASC', 'end' => 'go', 'ACC' => 'ga', 'GEN' => 'ga', 'INS' => 'giem'],
            '29' => ['only' => 'MASC', 'end' => 'o', 'ACC' => 'a', 'GEN' => 'a', 'INS' => 'em'],
            '30' => ['only' => 'MASC', 'end' => 'dź', 'ACC' => 'dzia', 'GEN' => 'dzia', 'INS' => 'dziem', 'VOC' => 'dziu'],
            '31' => ['only' => 'MASC', 'end' => 'ń', 'ACC' => 'nia', 'GEN' => 'nia', 'INS' => 'niem', 'VOC' => 'niu'],
            '32' => ['only' => 'MASC', 'end' => 'ć', 'ACC' => 'cia', 'GEN' => 'cia', 'INS' => 'ciem', 'VOC' => 'ciu'],
            '33' => ['only' => 'MASC', 'end' => 'ś', 'ACC' => 'sia', 'GEN' => 'sia', 'INS' => 'siem', 'VOC' => 'siu'],
            '34' => ['only' => 'MASC', 'end' => 'ź', 'ACC' => 'zia', 'GEN' => 'zia', 'INS' => 'ziem', 'VOC' => 'ziu'],
            '35' => ['only' => 'MASC', 'end' => 'ch', 'ACC' => 'cha', 'GEN' => 'cha', 'INS' => 'chem', 'VOC' => 'chu'],
            '36' => ['only' => 'MASC', 'end' => 'cz', 'ACC' => 'cza', 'GEN' => 'cza', 'INS' => 'czem', 'VOC' => 'czu'],
            '37' => ['only' => 'MASC', 'end' => 'sz', 'ACC' => 'sza', 'GEN' => 'sza', 'INS' => 'szem', 'VOC' => 'szu'],
            '38' => ['only' => 'MASC', 'end' => 'rz', 'ACC' => 'rza', 'GEN' => 'rza', 'INS' => 'rzem', 'VOC' => 'rzu'],
            '39' => ['only' => 'MASC', 'end' => 'dż', 'ACC' => 'dża', 'GEN' => 'dża', 'INS' => 'dżem', 'VOC' => 'dżu'],
            '40' => ['only' => 'MASC', 'end' => 'dz', 'ACC' => 'dza', 'GEN' => 'dza', 'INS' => 'dzem', 'VOC' => 'dzu'],
            '41' => ['only' => 'MASC', 'end' => 'st', 'ACC' => 'sta', 'GEN' => 'sta', 'INS' => 'stem', 'VOC' => 'ście'],
            '42' => ['only' => 'MASC', 'end' => 'zd', 'ACC' => 'zda', 'GEN' => 'zda', 'INS' => 'zdem', 'VOC' => 'ździe'],
            '43' => ['only' => 'MASC', 'end' => 'sł', 'ACC' => 'sła', 'GEN' => 'sła', 'INS' => 'słem', 'VOC' => 'śle'],
            '44' => ['only' => 'MASC', 'end' => 'k', 'ACC' => 'ka', 'GEN' => 'ka', 'INS' => 'kiem', 'VOC' => 'ku'],
            '45' => ['only' => 'MASC', 'end' => 'g', 'ACC' => 'ga', 'GEN' => 'ga', 'INS' => 'giem', 'VOC' => 'gu'],
            '46' => ['only' => 'MASC', 'end' => 'ż', 'ACC' => 'ża', 'GEN' => 'ża', 'INS' => 'żem', 'VOC' => 'żu'],
            '47' => ['only' => 'MASC', 'end' => 'h', 'ACC' => 'ha', 'GEN' => 'ha', 'INS' => 'hem', 'VOC' => 'hu'],
            '48' => ['only' => 'MASC', 'end' => 'c', 'ACC' => 'ca', 'GEN' => 'ca', 'INS' => 'cem', 'VOC' => 'cu'],
            '49' => ['only' => 'MASC', 'end' => 'l', 'ACC' => 'la', 'GEN' => 'la', 'INS' => 'lem', 'VOC' => 'lu'],
            '50' => ['only' => 'MASC', 'end' => 'j', 'ACC' => 'ja', 'GEN' => 'ja', 'INS' => 'jem', 'VOC' => 'ju'],
            '51' => ['only' => 'MASC', 'end' => 'q', 'ACC' => 'qa', 'GEN' => 'qa', 'INS' => 'qem', 'VOC' => 'qu'],
            '52' => ['only' => 'MASC', 'end' => 't', 'ACC' => 'ta', 'GEN' => 'ta', 'INS' => 'tem', 'VOC' => 'cie'],
            '53' => ['only' => 'MASC', 'end' => 'd', 'ACC' => 'da', 'GEN' => 'da', 'INS' => 'dem', 'VOC' => 'dzie'],
            '54' => ['only' => 'MASC', 'end' => 'r', 'ACC' => 'ra', 'GEN' => 'ra', 'INS' => 'rem', 'VOC' => 'rze'],
            '55' => ['only' => 'MASC', 'end' => 'ł', 'ACC' => 'ła', 'GEN' => 'ła', 'INS' => 'łem', 'VOC' => 'le'],
            '56' => ['only' => 'MASC', 'end' => 'n', 'ACC' => 'na', 'GEN' => 'na', 'INS' => 'nem', 'VOC' => 'nie'],
            '57' => ['only' => 'MASC', 'end' => 's', 'ACC' => 'sa', 'GEN' => 'sa', 'INS' => 'sem', 'VOC' => 'sie'],
            '58' => ['only' => 'MASC', 'end' => 'z', 'ACC' => 'za', 'GEN' => 'za', 'INS' => 'zem', 'VOC' => 'zie'],
            '59' => ['only' => 'MASC', 'end' => 'x', 'ACC' => 'xa', 'GEN' => 'xa', 'INS' => 'xem', 'VOC' => 'xie'],
            '60' => ['only' => 'MASC', 'end' => 'b', 'ACC' => 'ba', 'GEN' => 'ba', 'INS' => 'bem', 'VOC' => 'bie'],
            '61' => ['only' => 'MASC', 'end' => 'p', 'ACC' => 'pa', 'GEN' => 'pa', 'INS' => 'pem', 'VOC' => 'pie'],
            '62' => ['only' => 'MASC', 'end' => 'm', 'ACC' => 'ma', 'GEN' => 'ma', 'INS' => 'mem', 'VOC' => 'mie'],
            '63' => ['only' => 'MASC', 'end' => 'f', 'ACC' => 'fa', 'GEN' => 'fa', 'INS' => 'fem', 'VOC' => 'fie'],
            '64' => ['only' => 'MASC', 'end' => 'w', 'ACC' => 'wa', 'GEN' => 'wa', 'INS' => 'wem', 'VOC' => 'wie'],
            '65' => ['only' => 'MASC', 'end' => 'v', 'ACC' => 'va', 'GEN' => 'va', 'INS' => 'vem', 'VOC' => 'vie'],
        ],
        'number' => [
            '0' => ['word' => 'zero', 'MASC' => ['GEN' => 'a', 'INS' => 'em'], 'FEM' => ['GEN' => 'a', 'INS' => 'em']],
            '1' => ['word' => 'jeden', 'MASC' => ['ACC' => 'nego', 'GEN' => 'nego', 'INS' => 'nym'], 'FEM' => ['ACC' => 'ą', 'GEN' => 'ej', 'INS' => 'ą']],
            '2' => ['word' => 'dwa', 'MASC' => ['ACC' => 'óch', 'GEN' => 'óch', 'INS' => 'oma'], 'FEM' => ['GEN' => 'óch', 'INS' => 'ma']],
            '3' => ['word' => 'trzy', 'MASC' => ['ACC' => 'ech', 'GEN' => 'ech', 'INS' => 'ema'], 'FEM' => ['GEN' => 'ech', 'INS' => 'ema']],
            '4' => ['word' => 'cztery', 'MASC' => ['ACC' => 'ech', 'GEN' => 'ech', 'INS' => 'ema'], 'FEM' => ['GEN' => 'ech', 'INS' => 'ema']],
            '5' => ['word' => 'pięć', 'MASC' => ['ACC' => 'ciu', 'GEN' => 'ciu', 'INS' => 'cioma'], 'FEM' => ['GEN' => 'ciu', 'INS' => 'cioma']],
            '6' => ['word' => 'sześć', 'MASC' => ['ACC' => 'ciu', 'GEN' => 'ciu', 'INS' => 'cioma'], 'FEM' => ['GEN' => 'ciu', 'INS' => 'cioma']],
            '7' => ['word' => 'siedem', 'MASC' => ['ACC' => 'miu', 'GEN' => 'miu', 'INS' => 'mioma'], 'FEM' => ['GEN' => 'miu', 'INS' => 'mioma']],
            '8' => ['word' => 'osiem', 'MASC' => ['ACC' => 'śmiu', 'GEN' => 'śmiu', 'INS' => 'śmioma'], 'FEM' => ['GEN' => 'śmiu', 'INS' => 'śmioma']],
            '9' => ['word' => 'dziewięć', 'MASC' => ['ACC' => 'ciu', 'GEN' => 'ciu', 'INS' => 'cioma'], 'FEM' => ['GEN' => 'ciu', 'INS' => 'cioma']],
            '10' => ['word' => 'dziesięć', 'MASC' => ['ACC' => 'ciu', 'GEN' => 'ciu', 'INS' => 'cioma'], 'FEM' => ['GEN' => 'ciu', 'INS' => 'cioma']],
            '11' => ['word' => 'jedenaście', 'MASC' => ['ACC' => 'stu', 'GEN' => 'stu', 'INS' => 'stoma'], 'FEM' => ['GEN' => 'stu', 'INS' => 'stoma']],
            '12' => ['word' => 'dwanaście', 'MASC' => ['ACC' => 'unastu', 'GEN' => 'unastu', 'INS' => 'unastoma'], 'FEM' => ['GEN' => 'unastu', 'INS' => 'unastoma']],
            '13' => ['word' => 'trzynaście', 'MASC' => ['ACC' => 'stu', 'GEN' => 'stu', 'INS' => 'stoma'], 'FEM' => ['GEN' => 'stu', 'INS' => 'stoma']],
            '14' => ['word' => 'czternaście', 'MASC' => ['ACC' => 'stu', 'GEN' => 'stu', 'INS' => 'stoma'], 'FEM' => ['GEN' => 'stu', 'INS' => 'stoma']],
            '15' => ['word' => 'piętnaście', 'MASC' => ['ACC' => 'stu', 'GEN' => 'stu', 'INS' => 'stoma'], 'FEM' => ['GEN' => 'stu', 'INS' => 'stoma']],
            '16' => ['word' => 'szesnaście', 'MASC' => ['ACC' => 'stu', 'GEN' => 'stu', 'INS' => 'stoma'], 'FEM' => ['GEN' => 'stu', 'INS' => 'stoma']],
            '17' => ['word' => 'siedemnaście', 'MASC' => ['ACC' => 'stu', 'GEN' => 'stu', 'INS' => 'stoma'], 'FEM' => ['GEN' => 'stu', 'INS' => 'stoma']],
            '18' => ['word' => 'osiemnaście', 'MASC' => ['ACC' => 'stu', 'GEN' => 'stu', 'INS' => 'stoma'], 'FEM' => ['GEN' => 'stu', 'INS' => 'stoma']],
            '19' => ['word' => 'dziewiętnaście', 'MASC' => ['ACC' => 'stu', 'GEN' => 'stu', 'INS' => 'stoma'], 'FEM' => ['GEN' => 'stu', 'INS' => 'stoma']],
            '20' => ['word' => 'dwadzieścia', 'MASC' => ['ACC' => 'udziestu', 'GEN' => 'udziestu', 'INS' => 'udziestoma'], 'FEM' => ['GEN' => 'udziestu', 'INS' => 'udziestoma']],
            '30' => ['word' => 'trzydzieści', 'MASC' => ['ACC' => 'stu', 'GEN' => 'stu', 'INS' => 'stoma'], 'FEM' => ['GEN' => 'stu', 'INS' => 'stoma']],
            '40' => ['word' => 'czterdzieści', 'MASC' => ['ACC' => 'stu', 'GEN' => 'stu', 'INS' => 'stoma'], 'FEM' => ['GEN' => 'stu', 'INS' => 'stoma']],
            '50' => ['word' => 'pięćdziesiąt', 'MASC' => ['ACC' => 'ęciu', 'GEN' => 'ęciu', 'INS' => 'ęcioma'], 'FEM' => ['GEN' => 'ęciu', 'INS' => 'ęcioma']],
            '60' => ['word' => 'sześćdziesiąt', 'MASC' => ['ACC' => 'ęciu', 'GEN' => 'ęciu', 'INS' => 'ęcioma'], 'FEM' => ['GEN' => 'ęciu', 'INS' => 'ęcioma']],
            '70' => ['word' => 'siedemdziesiąt', 'MASC' => ['ACC' => 'ęciu', 'GEN' => 'ęciu', 'INS' => 'ęcioma'], 'FEM' => ['GEN' => 'ęciu', 'INS' => 'ęcioma']],
            '80' => ['word' => 'osiemdziesiąt', 'MASC' => ['ACC' => 'ęciu', 'GEN' => 'ęciu', 'INS' => 'ęcioma'], 'FEM' => ['GEN' => 'ęciu', 'INS' => 'ęcioma']],
            '90' => ['word' => 'dziewięćdziesiąt', 'MASC' => ['ACC' => 'ęciu', 'GEN' => 'ęciu', 'INS' => 'ęcioma'], 'FEM' => ['GEN' => 'ęciu', 'INS' => 'ęcioma']],
            '100' => ['word' => 'sto', 'MASC' => ['ACC' => 'u', 'GEN' => 'u', 'INS' => 'ma'], 'FEM' => ['GEN' => 'u', 'INS' => 'ma']],
            '200' => ['word' => 'dwieście', 'MASC' => ['ACC' => 'ustu', 'GEN' => 'ustu', 'INS' => 'ustoma'], 'FEM' => ['GEN' => 'ustu', 'INS' => 'ustoma']],
            '300' => ['word' => 'trzysta', 'MASC' => ['ACC' => 'u', 'GEN' => 'u', 'INS' => 'oma'], 'FEM' => ['GEN' => 'u', 'INS' => 'oma']],
            '400' => ['word' => 'czterysta', 'MASC' => ['ACC' => 'u', 'GEN' => 'u', 'INS' => 'oma'], 'FEM' => ['GEN' => 'u', 'INS' => 'oma']],
            '500' => ['word' => 'pięćset', 'MASC' => ['ACC' => 'ciuset', 'GEN' => 'ciuset', 'INS' => 'ciuset'], 'FEM' => ['GEN' => 'ciuset', 'INS' => 'ciuset']],
            '600' => ['word' => 'sześćset', 'MASC' => ['ACC' => 'ciuset', 'GEN' => 'ciuset', 'INS' => 'ciuset'], 'FEM' => ['GEN' => 'ciuset', 'INS' => 'ciuset']],
            '700' => ['word' => 'siedemset', 'MASC' => ['ACC' => 'miuset', 'GEN' => 'miuset', 'INS' => 'miuset'], 'FEM' => ['GEN' => 'miuset', 'INS' => 'miuset']],
            '800' => ['word' => 'osiemset', 'MASC' => ['ACC' => 'śmiuset', 'GEN' => 'śmiuset', 'INS' => 'śmiuset'], 'FEM' => ['GEN' => 'śmiuset', 'INS' => 'śmiuset']],
            '900' => ['word' => 'dziewięćset', 'MASC' => ['ACC' => 'ciuset', 'GEN' => 'ciuset', 'INS' => 'ciuset'], 'FEM' => ['GEN' => 'ciuset', 'INS' => 'ciuset']],
            '1000' => ['word' => 'tysiąc', 'SG' => ['GEN' => 'a', 'INS' => 'em'], 'PAUC' => ['GEN' => 'ęcy', 'INS' => 'ami'], 'PL' => ['INS' => 'ącami']],
            '1000000' => ['word' => 'milion', 'SG' => ['GEN' => 'a', 'INS' => 'em'], 'PAUC' => ['GEN' => 'ów', 'INS' => 'ami'], 'PL' => ['INS' => 'ami']],
            '1000000000' => ['word' => 'miliard', 'SG' => ['GEN' => 'a', 'INS' => 'em'], 'PAUC' => ['GEN' => 'ów', 'INS' => 'ami'], 'PL' => ['INS' => 'ami']],
            '1000000000000' => ['word' => 'bilion', 'SG' => ['GEN' => 'a', 'INS' => 'em'], 'PAUC' => ['GEN' => 'ów', 'INS' => 'ami'], 'PL' => ['INS' => 'ami']],
            '1000000000000000' => ['word' => 'biliard', 'SG' => ['GEN' => 'a', 'INS' => 'em'], 'PAUC' => ['GEN' => 'ów', 'INS' => 'ami'], 'PL' => ['INS' => 'ami']],
            '1000000000000000000' => ['word' => 'trylion', 'SG' => ['GEN' => 'a', 'INS' => 'em'], 'PAUC' => ['GEN' => 'ów', 'INS' => 'ami'], 'PL' => ['INS' => 'ami']],
        ],
    ],

    'pl' => [
        'choice' => ['bez' => 'Bez tytułu', 'pan' => '{Pan.NOM@target}', 'ty' => 'Ty'],
        'title' => [
            'MASC' => ['NOM' => 'pan', 'ACC' => 'pana', 'GEN' => 'pana', 'INS' => 'panem', 'VOC' => 'panie'],
            'FEM' => ['NOM' => 'pani', 'ACC' => 'panią', 'GEN' => 'pani', 'INS' => 'panią', 'VOC' => 'pani'],
        ],
        'starts' => 'pan pani',
        'menu' => 'Forma grzecznościowa',
        'self_label' => 'Moja forma grzecznościowa',
        'app_label' => 'Forma pronowa',
        'full' => '{Pan.NOM@you} może ustawić formę grzecznościową dla najwyżej 100 osób',
    ],

    'prono' => [
        'ty' => [
            'friends.add_button' => 'Dodaj {znajomy.N.ACC@target}',
            'friends.accept' => 'Akceptuj',
            'friends.decline' => 'Odrzuć',
            'friends.retract' => 'Wycofaj',
            'friends.gather_crew' => 'Zbierz załogę',
            'friends.send_message' => 'Wyślij wiadomość',
            'friends.ignore' => 'Ignoruj',
            'theatres.create' => 'Utwórz teatr',
            'theatres.add' => 'Dodaj słuchacza',
            'theatres.leave' => 'Opuść teatr',
            'theatres.broadcast_placeholder' => 'Nadawaj do teatru...',
            'theatres.send' => 'Nadaj',
            'theatres.promote' => 'Ustaw jako {mówca.N.ACC@target}',
            'theatres.demote' => 'Ustaw jako {słuchacz.N.ACC@target}',
            'generic.cancel' => 'Anuluj',
            'generic.confirm' => 'Potwierdź',
            'call.start' => 'Zadzwoń',
            'call.accept' => 'Odbierz',
            'call.decline' => 'Odrzuć',
            'call.mute' => 'Wycisz',
            'call.unmute' => 'Wyłącz wyciszenie',
            'call.hang_up' => 'Rozłącz',
            'call.menu_ptt' => 'Naciśnij, aby mówić',
            'chat.like' => 'Polub',
            'chat.reply' => 'Odpowiedz',
            'chat.edit' => 'Edytuj',
            'chat.delete' => 'Usuń',
            'chat.copy' => 'Kopiuj',
            'chat.copy_raw' => 'Kopiuj surowy',
            'chat.remove_like' => 'Usuń polubienie',
            'chat.remove_likes' => 'Usuń polubienia',
            'chat.cut' => 'Wytnij',
            'chat.paste' => 'Wklej',
            'chat.copy_image' => 'Kopiuj obraz',
            'chat.create_group' => 'Utwórz grupę',
            'chat.add_to_group' => 'Dodaj do grupy',
            'chat.leave_group' => 'Opuść grupę',
            'chat.resend' => 'Wyślij ponownie',
            'search.title' => 'Szukaj',
            'search.dm_with' => 'Szukaj w wiadomościach z {name}{INS@name}',
            'search.in' => 'Szukaj w {name}',
            'search.clear_history' => 'Wyczyść historię wyszukiwania',
            'profile.block_button' => 'Zablokuj',
            'profile.unblock_button' => 'Odblokuj',
            'settings.emoji_convert' => 'Zamieniaj tekst na emoji',
            'settings.v31np_down' => 'Otwieraj .v31np w dół',
            'settings.show_blocked' => 'Pokazuj zablokowane wiadomości',
            'settings.storage_autodelete' => 'Automatycznie usuwaj multimedia z pamięci podręcznej',
            'settings.storage_chat_days' => 'Usuwaj czaty nieotwierane przez',
            'settings.close' => 'Zamknij',
            'settings.change_name' => 'Zmień nazwę',
            'settings.change_password' => 'Zmień hasło',
            'settings.confirm_password' => 'Potwierdź hasło',
            'settings.upload_avatar' => 'Prześlij awatar',
            'settings.upload_ambiance' => 'Prześlij tło',
            'settings.logout' => 'Wyloguj',
            'settings.logout_desc' => 'Zakończ bieżącą sesję',
            'settings.save' => 'Zapisz',
            'settings.lock_full' => 'Pokazuj nadawcę i wiadomość',
            'settings.lock_sender' => 'Pokazuj tylko nadawcę',
            'settings.lock_none' => 'Nie pokazuj niczego',
            'settings.dm_server_members' => 'Zezwalaj na wiadomości od członków serwera',
            'settings.dm_theatre_speakers' => 'Zezwalaj na wiadomości od mówców',
            'settings.dm_theatre_listeners' => 'Zezwalaj na wiadomości od słuchaczy',
            'settings.dm_groups' => 'Zezwalaj na wiadomości od grup',
            'settings.dm_strangers' => 'Zezwalaj na wiadomości prywatne od nieznajomych',
            'settings.vc_server_members' => 'Zezwalaj na czaty głosowe od członków serwera',
            'settings.vc_theatre_speakers' => 'Zezwalaj na czaty głosowe od mówców teatru',
            'settings.vc_theatre_listeners' => 'Zezwalaj na czaty głosowe od słuchaczy teatru',
            'settings.vc_groups' => 'Zezwalaj na czaty głosowe od grup',
            'settings.vc_strangers' => 'Zezwalaj na czaty głosowe od nieznajomych',
            'settings.split_text_prompt' => 'Dziel długie wiadomości',
            'settings.setting_apperance' => 'Pokaż wszystkie ustawienia na jednej stronie',
            'settings.junicode_show_prompt' => 'Używaj wersji strony z szeryfami',
            'settings.maru_marks' => 'Używaj wersji maru',
            'settings.log_all_out' => 'WYLOGUJ WSZYSTKIE SESJE',
            'settings.log_out_device' => 'Wyloguj',
            'settings.delete_account' => 'Usuń konto',
            'settings.node_carry' => 'Przenoś dla innych',
            'settings.view_people' => 'Pokaż członków',
            'mesh.prompt_now' => 'Popraw teraz',
            'status.set_status' => 'Ustaw status',
            'notifications.mark_read' => 'Oznacz jako przeczytane',
            'notifications.clear_all' => 'Wyczyść wszystko',
            'add_friend.button' => 'Dodaj',
            'hover_profile.set_status' => 'Ustaw status',
            'hover_profile.view_profile' => 'Zobacz profil',
            'action_menu.open_profile' => 'Otwórz profil',
            'action_menu.read_all' => 'Oznacz jako przeczytane',
            'action_menu.silence' => 'Wycisz',
            'action_menu.unsilence' => 'Wyłącz wyciszenie',
            'action_menu.pin' => 'Przypnij',
            'action_menu.unpin' => 'Odepnij',
            'action_menu.close' => 'Zamknij',
            'action_menu.remove_friend' => 'Usuń {znajomy.N.ACC@target}',
            'action_menu.leave_group' => 'Opuść grupę',
            'action_menu.remove_from_group' => 'Usuń z grupy',
            'action_menu.set_owner' => 'Ustaw {właściciel.N.ACC@target}',
            'emoji.search' => 'SZUKAJ EMOJI...',
            'gif.search' => 'SZUKAJ GIF-ÓW...',
            'crop.title' => 'Dostosuj obraz',
            'crop.apply' => 'Zastosuj',
            'crop.cancel' => 'Anuluj',
            'crop.reset' => 'Resetuj',
            'crop.trim' => 'Przytnij',
            'viewer.close' => 'Zamknij',
            'viewer.download' => 'Pobierz',
            'viewer.open_original' => 'Otwórz oryginał',
            'image.change' => 'Zmień',
            'image.view' => 'Zobacz',
            'image.revert' => 'Przywróć',
            'welcome.greeting' => 'Witaj, {name}{VOC@name}',
            'welcome.subtitle' => 'Wybierz rozmowę z paska bocznego lub rozpocznij nową.',
            'friends.empty_blocked' => 'Nikomu nie zamykasz drzwi.',
            'friends.error_not_yours' => 'To nie Twoja oczekująca prośba',
            'dms.empty' => 'Dodaj znajomych, aby rozpocząć rozmowę',
            'servers.empty' => 'Dołącz lub utwórz serwer',
            'chat.input_placeholder' => 'Napisz wiadomość...',
            'chat.listener_notice' => 'Jesteś {słuchacz.N.INS@you}',
            'chat.untrusten_media' => 'Niezaufane multimedia — kliknij, aby załadować',
            'chat.untrusten_media_confirm' => 'Na pewno? Spowoduje to załadowanie multimediów bezpośrednio ze źródła, które zobaczy Twój adres IP.',
            'chat.morethan10items' => 'Nie możesz dołączyć więcej niż 10 plików.',
            'chat.editing_with_attachment_error' => 'W trakcie edycji nie dodasz załączników',
            'chat.overlayupload' => 'Upuść, aby dołączyć plik',
            'chat.reply_far' => 'Za daleko w górę czatu. Kliknij, aby tam przejść.',
            'chat.download' => 'Kliknij, aby pobrać przesłany plik',
            'chat.go_to_latest' => 'Kliknij, aby przejść do najnowszej wiadomości',
            'chat.empty' => 'Brak wiadomości. Napisz coś, aby rozpocząć.',
            'chat.start_dm' => 'To początek historii Twoich wiadomości prywatnych z {name}{INS@name}.',
            'chat.start_group' => 'Witaj na początku grupy {name}.',
            'chat.start_channel' => 'Witaj na początku kanału {name}.',
            'chat.load_failed' => 'Nie udało się wczytać wiadomości. Kliknij, aby spróbować ponownie.',
            'chat.send_failed' => 'Nie udało się wysłać wiadomości. Przytrzymaj, aby spróbować ponownie.',
            'chat.send_refused' => 'Nie udało się dostarczyć wiadomości. Możliwe powody: nie masz z {adresat.N.INS@peer} wspólnego serwera, masz tam wyłączone wiadomości prywatne, {adresat.N.NOM@peer} przyjmuje je tylko od znajomych albo Cię blokuje.',
            'chat.send_rate_limited' => 'Wysyłasz wiadomości zbyt szybko!',
            'chat.send_too_long' => 'Skróć wiadomość. Z szacunku dla innych limit to {n} {znak.N@n}.',
            'search.error' => 'Kurczę, upuściliśmy lupę. Eee… spróbujesz wyszukać jeszcze raz?',
            'settings.description_placeholder' => 'Napisz coś o sobie…',
            'settings.your_pin' => 'Twój PIN',
            'settings.your_pin_warn' => 'Twój PIN jest prywatnym identyfikatorem. Udostępniaj go tylko zaufanym osobom.',
            'settings.delete_account_confirm' => 'Osierocić to konto? Wymażemy Twoją nazwę, pocztę i zdjęcia i nie da się ich odzyskać. Twoje wiadomości zostaną i będą należeć do {anonimowy.ADJ.GEN@you} sieroty. Na pewno?',
            'mesh.prompt_text' => 'Sieć pronowa poprawiła wiadomości lub członków, których już {widziałeś.V.PST@you}.',
            'groups.create' => 'Podaj nazwę grupy',
            'notifications.friend_request' => '{name} {wysłał.V.PST@name} Ci zaproszenie do znajomych',
            'notifications.friend_accept' => 'Jesteś teraz {znajomym.N@you} {name}{GEN@name}',
            'notifications.friend_remove' => '{name} {usun.V.PST@name} Cię ze znajomych',
            'notifications.mention' => '{name} {wspomniał.V.PST@name} o Tobie',
            'notifications.server_invite' => '{name} {zaprosił.V.PST@name} Cię do {server}',
            'add_friend.error_invalid_format' => 'Użyj formatu: nazwa#1234',
            'add_friend.error_self' => 'Nie możesz dodać {samego.ADJ@you} siebie',
            'add_friend.error_already_friends' => 'Już jesteście znajomymi',
            'add_friend.error_other' => 'Hm, nie udało się. Sprawdź, czy wielkość liter, pisownia, spacje i liczby się zgadzają.',
            'action_menu.set_owner_confirm' => 'Uczynić tę osobę {właściciel.N@target}? Przekażesz swoje prawa {właściciel.N.GEN@you}.',
            'action_menu.block_confirm' => 'Zablokować {ten.DET.ACC@target} {użytkownik.N.ACC@target}? Nie będziecie się już nawzajem widzieć.',
            'emoji.user' => 'TWOJE EMOJI',
            'crop.drag_hint' => 'Przeciągnij, aby zmienić położenie · przewiń, aby powiększyć',
            'pl.full' => 'Możesz ustawić formę grzecznościową dla najwyżej 100 osób',
        ],
    ],

    'rules' => [
        'gender' => 'MASC', // (not in base English)
        'SG' => 'n = 1',                                 // n = 1
        'PAUC' => 'n % 10 = 2..4 and n % 100 != 12..14', // (not in base English)
        'PL' => '',                                      // 
    ],

    'forms' => [
        'Pan.NOM.MASC.SG' => 'Pan',
        'Pan.NOM.FEM.SG' => 'Pani',
        'Pan.ACC.MASC.SG' => 'Pana',
        'Pan.ACC.FEM.SG' => 'Panią',
        'Pan.GEN.MASC.SG' => 'Pana',
        'Pan.GEN.FEM.SG' => 'Pani',
        'Pan.DAT.MASC.SG' => 'Panu',
        'Pan.DAT.FEM.SG' => 'Pani',
        'Pan.LOC.MASC.SG' => 'Panu',
        'Pan.LOC.FEM.SG' => 'Pani',
        'PAN.GEN.MASC.SG' => 'PANA',
        'PAN.GEN.FEM.SG' => 'PANI',
        'widział.V.PST.MASC.SG' => 'widział',
        'widział.V.PST.FEM.SG' => 'widziała',
        'wiadomość.N.SG' => 'wiadomość', // (not in base English)
        'wiadomość.N.PAUC' => 'wiadomości', // (not in base English)
        'wiadomość.N.PL' => 'wiadomości', // (not in base English)
        'nowy.ADJ.SG' => 'nowa', // (not in base English)
        'nowy.ADJ.PAUC' => 'nowe', // (not in base English)
        'nowy.ADJ.PL' => 'nowych', // (not in base English)
        'plik.N.SG' => 'plik', // (not in base English)
        'plik.N.PAUC' => 'pliki', // (not in base English)
        'plik.N.PL' => 'plików', // (not in base English)
        'miesiąc.N.SG' => 'miesiąc', // (not in base English)
        'miesiąc.N.PAUC' => 'miesiące', // (not in base English)
        'miesiąc.N.PL' => 'miesięcy', // (not in base English)
        'dzień.N.SG' => 'dzień', // (not in base English)
        'dzień.N.PAUC' => 'dni', // (not in base English)
        'dzień.N.PL' => 'dni', // (not in base English)
        'znak.N.SG' => 'znak', // (not in base English)
        'znak.N.PAUC' => 'znaki', // (not in base English)
        'znak.N.PL' => 'znaków', // (not in base English)
        'dodał.V.PST.MASC.SG' => 'dodał', // (not in base English)
        'dodał.V.PST.FEM.SG' => 'dodała', // (not in base English)
        'usun.V.PST.MASC.SG' => 'usunął', // (not in base English)
        'usun.V.PST.FEM.SG' => 'usunęła', // (not in base English)
        'opuścił.V.PST.MASC.SG' => 'opuścił', // (not in base English)
        'opuścił.V.PST.FEM.SG' => 'opuściła', // (not in base English)
        'dołączył.V.PST.MASC.SG' => 'dołączył', // (not in base English)
        'dołączył.V.PST.FEM.SG' => 'dołączyła', // (not in base English)
        'rozpocz.V.PST.MASC.SG' => 'rozpoczął', // (not in base English)
        'rozpocz.V.PST.FEM.SG' => 'rozpoczęła', // (not in base English)
        'nazwał.V.PST.MASC.SG' => 'nazwał', // (not in base English)
        'nazwał.V.PST.FEM.SG' => 'nazwała', // (not in base English)
        'zmienił.V.PST.MASC.SG' => 'zmienił', // (not in base English)
        'zmienił.V.PST.FEM.SG' => 'zmieniła', // (not in base English)
        'utworzył.V.PST.MASC.SG' => 'utworzył', // (not in base English)
        'utworzył.V.PST.FEM.SG' => 'utworzyła', // (not in base English)
        'polubił.V.PST.MASC.SG' => 'polubił', // (not in base English)
        'polubił.V.PST.FEM.SG' => 'polubiła', // (not in base English)
        'właściciel.N.MASC.SG' => 'właścicielem', // (not in base English)
        'właściciel.N.FEM.SG' => 'właścicielką', // (not in base English)
        'powiedział.V.PST.MASC.SG' => 'powiedział', // (not in base English)
        'powiedział.V.PST.FEM.SG' => 'powiedziała', // (not in base English)
        'wysłał.V.PST.MASC.SG' => 'wysłał', // (not in base English)
        'wysłał.V.PST.FEM.SG' => 'wysłała', // (not in base English)
        'wspomniał.V.PST.MASC.SG' => 'wspomniał', // (not in base English)
        'wspomniał.V.PST.FEM.SG' => 'wspomniała', // (not in base English)
        'zaprosił.V.PST.MASC.SG' => 'zaprosił', // (not in base English)
        'zaprosił.V.PST.FEM.SG' => 'zaprosiła', // (not in base English)
        'znajomym.N.MASC.SG' => 'znajomym', // (not in base English)
        'znajomym.N.FEM.SG' => 'znajomą', // (not in base English)
        'użytkownik.N.MASC.SG' => 'użytkownika', // (not in base English)
        'użytkownik.N.FEM.SG' => 'użytkowniczki', // (not in base English)
        'samego.ADJ.MASC.SG' => 'samego', // (not in base English)
        'samego.ADJ.FEM.SG' => 'samej', // (not in base English)
        'słuchacz.N.INS.MASC.SG' => 'SŁUCHACZEM', // (not in base English)
        'słuchacz.N.INS.FEM.SG' => 'SŁUCHACZKĄ', // (not in base English)
        'słuchacz.N.ACC.MASC.SG' => 'SŁUCHACZA', // (not in base English)
        'słuchacz.N.ACC.FEM.SG' => 'SŁUCHACZKĘ', // (not in base English)
        'mówca.N.ACC.MASC.SG' => 'MÓWCĘ', // (not in base English)
        'mówca.N.ACC.FEM.SG' => 'MÓWCZYNIĘ', // (not in base English)
        'adresat.N.NOM.MASC.SG' => 'adresat', // (not in base English)
        'adresat.N.NOM.FEM.SG' => 'adresatka', // (not in base English)
        'adresat.N.INS.MASC.SG' => 'adresatem', // (not in base English)
        'adresat.N.INS.FEM.SG' => 'adresatką', // (not in base English)
        'użytkownik.N.NOM.MASC.SG' => 'Użytkownik', // (not in base English)
        'użytkownik.N.NOM.FEM.SG' => 'Użytkowniczka', // (not in base English)
        'użytkownik.N.ACC.MASC.SG' => 'użytkownika', // (not in base English)
        'użytkownik.N.ACC.FEM.SG' => 'użytkowniczkę', // (not in base English)
        'zajęty.ADJ.MASC.SG' => 'zajęty', // (not in base English)
        'zajęty.ADJ.FEM.SG' => 'zajęta', // (not in base English)
        'ten.DET.ACC.MASC.SG' => 'tego', // (not in base English)
        'ten.DET.ACC.FEM.SG' => 'tę', // (not in base English)
        'anonimowy.ADJ.GEN.MASC.SG' => 'anonimowego', // (not in base English)
        'anonimowy.ADJ.GEN.FEM.SG' => 'anonimowej', // (not in base English)
        'znajomy.N.ACC.MASC.SG' => 'znajomego', // (not in base English)
        'znajomy.N.ACC.FEM.SG' => 'znajomą', // (not in base English)
        'właściciel.N.GEN.MASC.SG' => 'właściciela', // (not in base English)
        'właściciel.N.GEN.FEM.SG' => 'właścicielki', // (not in base English)
        'znajomy.N.NOM.MASC.PL' => 'Znajomi', // (not in base English)
        'znajomy.N.NOM.FEM.PL' => 'Znajome', // (not in base English)
        'znajomy.N.NOM.LOW.MASC.PL' => 'znajomi', // (not in base English)
        'znajomy.N.NOM.LOW.FEM.PL' => 'znajome', // (not in base English)
        'wszyscy.DET.MASC.PL' => 'Wszyscy', // (not in base English)
        'wszyscy.DET.FEM.PL' => 'Wszystkie', // (not in base English)
        'zablokowany.ADJ.MASC.PL' => 'Zablokowani', // (not in base English)
        'zablokowany.ADJ.FEM.PL' => 'Zablokowane', // (not in base English)
        'wspólny.ADJ.MASC.PL' => 'Wspólni', // (not in base English)
        'wspólny.ADJ.FEM.PL' => 'Wspólne', // (not in base English)
        'właściciel.N.ACC.MASC.SG' => 'właściciela', // (not in base English)
        'właściciel.N.ACC.FEM.SG' => 'właścicielkę', // (not in base English)
        'mówca.N.NOM.MASC.SG' => 'Mówca', // (not in base English)
        'mówca.N.NOM.FEM.SG' => 'Mówczyni', // (not in base English)
        'Aktywny.ADJ.MASC.SG' => 'Aktywny',
        'Aktywny.ADJ.FEM.SG' => 'Aktywna',
        'widziałeś.V.PST.MASC.SG' => 'widziałeś',
        'widziałeś.V.PST.FEM.SG' => 'widziałaś',
    ],
];
