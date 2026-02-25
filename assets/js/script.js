// Jodoo Survey - WordPress Compatible Script
// Records start time for response time reward calculation
const surveyStartTime = Date.now();

(function ($) {
    'use strict';

    $(document).ready(function () {

        const step0 = $('#step-0');
        const step1 = $('#step-1');
        const step2 = $('#step-2');
        const step3 = $('#step-3');
        const step4 = $('#step-4');
        const stepFinish = $('#step-finish');
        const popupSuccess = $('#popup-success');

        // Fitur: Cek jika user sudah pernah mengisi survey (localStorage)
        const storageKey = 'jodoo_survey_completed';
        if (localStorage.getItem(storageKey)) {
            step0.hide();
            stepFinish.show();

            // Tampilkan notifikasi kecil
            showNotification();
        }

        function showNotification() {
            $('#popup-already-filled').css('display', 'flex');
        }

        $('#already-filled-close').on('click', function () {
            $('#popup-already-filled').hide();
        });

        $('#popup-already-filled').on('click', function (e) {
            if (e.target === this) $(this).hide();
        });

        // ================================
        // SCROLL HELPER (KE SURVEY HEADER)
        // ================================
        function scrollToSurveyHeader() {
            setTimeout(function () {

                // Cari STEP yang sedang aktif (tidak display:none)
                const activeStep = $('.survey-container:visible, #step-0:visible').first();

                if (!activeStep.length) return;

                // Cari survey-header di dalam step aktif
                const header = activeStep.find('.survey-header').first();

                if (header.length) {
                    $('html, body').animate({
                        scrollTop: header.offset().top - 100
                    }, 400);
                } else {
                    // fallback: scroll ke awal step
                    $('html, body').animate({
                        scrollTop: activeStep.offset().top - 100
                    }, 400);
                }

            }, 200); // Elementor render delay
        }


        // Store form data
        let surveyData = {};

        // ================================
        // INTRO FORM
        // ================================
        $('#intro-form').on('submit', function (e) {
            e.preventDefault();

            surveyData.nama = $('#input-nama').val();
            surveyData.email = $('#input-email').val();

            step0.hide();
            step1.show();
            scrollToSurveyHeader();
        });

        // ================================
        // OPTION VISUAL FEEDBACK
        // ================================
        $(document).on('click', '.option-box', function () {
            const $grid = $(this).closest('.options-grid');
            if ($grid.length) {
                $grid.find('.option-box').removeClass('selected');
                $(this).addClass('selected');
            }
        });

        // ================================
        // LAINNYA FIELD TOGGLES
        // ================================
        $('#select-tujuan').on('change', function () {
            $('#tujuan-lainnya-wrapper').toggle($(this).val() === 'lainnya');
        });

        $(document).on('change', '#masalah-lainnya-check', function () {
            $('#masalah-lainnya-wrapper').toggle($(this).is(':checked'));
        });

        $(document).on('change', '#percaya-lainnya-check', function () {
            $('#percaya-lainnya-wrapper').toggle($(this).is(':checked'));
        });

        $(document).on('change', '#premium-ya', function () {
            if ($(this).is(':checked')) {
                $('#harga-question').show();
            }
        });

        $(document).on('change', '#premium-tidak', function () {
            if ($(this).is(':checked')) {
                $('#harga-question').hide();
            }
        });

        // ================================
        // STEP 1 → STEP 2
        // ================================
        $('#btn-next-1').on('click', function () {
            const usia = $('input[name="usia"]:checked').val();
            const gender = $('input[name="gender"]:checked').val();

            if (!usia || !gender) {
                alert('Silakan pilih Usia dan Jenis Kelamin');
                return;
            }

            surveyData.usia = usia;
            surveyData.gender = gender;
            surveyData.progress = 25;

            step1.hide();
            step2.show();
            scrollToSurveyHeader();
        });

        // ================================
        // STEP 2 → STEP 3
        // ================================
        $('#btn-next-2').on('click', function () {
            if (!$('#select-frustasi').val()) {
                alert('Silakan pilih jawaban frustasi');
                return;
            }
            if ($('input[name="sumber[]"]:checked').length === 0) {
                alert('Silakan pilih minimal satu sumber');
                return;
            }
            if (!$('#select-tujuan').val()) {
                alert('Silakan pilih tujuan');
                return;
            }
            if ($('input[name="masalah[]"]:checked').length === 0) {
                alert('Silakan pilih minimal satu masalah');
                return;
            }

            surveyData.frustasi = $('#select-frustasi').val();
            surveyData.sumber = $('input[name="sumber[]"]:checked').map(function () { return this.value; }).get();
            surveyData.tujuan = $('#select-tujuan').val();
            surveyData.masalah = $('input[name="masalah[]"]:checked').map(function () { return this.value; }).get();
            surveyData.progress = 50;

            step2.hide();
            step3.show();
            scrollToSurveyHeader();
        });

        // Limit checkbox percaya max 3
        $(document).on('change', 'input[name="percaya[]"]', function () {
            if ($('input[name="percaya[]"]:checked').length > 3) {
                $(this).prop('checked', false);
                alert('Maksimal 3 pilihan');
            }
        });

        // ================================
        // STEP 3 → STEP 4
        // ================================
        $('#btn-next-3').on('click', function () {
            if (!$('#select-fitur-ingin').val()) {
                alert('Silakan pilih fitur');
                return;
            }
            if (!$('input[name="rating_ai"]:checked').val()) {
                alert('Silakan pilih rating AI');
                return;
            }
            if (!$('#select-matches').val()) {
                alert('Silakan pilih preferensi matches');
                return;
            }
            if ($('input[name="percaya[]"]:checked').length === 0) {
                alert('Silakan pilih minimal satu alasan');
                return;
            }

            surveyData.fiturIngin = $('#select-fitur-ingin').val();
            surveyData.ratingAi = $('input[name="rating_ai"]:checked').val();
            surveyData.matchesPref = $('#select-matches').val();
            surveyData.percaya = $('input[name="percaya[]"]:checked').map(function () { return this.value; }).get();
            surveyData.progress = 80;

            step3.hide();
            step4.show();
            scrollToSurveyHeader();
        });

        // ================================
        // STEP 4 → FINISH
        // ================================
        $('#btn-selesai').on('click', function () {
            const premium = $('input[name="premium"]:checked').val();
            if (!premium) {
                alert('Silakan pilih Ya atau Tidak');
                return;
            }

            surveyData.premium = premium;
            if (premium === 'ya') {
                const harga = $('input[name="harga"]:checked').val();
                if (!harga) {
                    alert('Silakan pilih harga');
                    return;
                }
                surveyData.harga = harga;
            }

            // Capture Lainnya fields
            if ($('#select-tujuan').val() === 'lainnya') {
                surveyData.tujuanLainnya = $('#input-tujuan-lainnya').val();
            }

            if ($('#masalah-lainnya-check').is(':checked')) {
                surveyData.masalahLainnya = $('#input-masalah-lainnya').val();
            }

            if ($('#percaya-lainnya-check').is(':checked')) {
                surveyData.percayaLainnya = $('#input-percaya-lainnya').val();
            }

            surveyData.progress = 100;
            surveyData.responseTimeMinutes = ((Date.now() - surveyStartTime) / 60000).toFixed(2);

            // Visual Feedback for Coins
            if (parseFloat(surveyData.responseTimeMinutes) < 2) {
                $('.jcoins-amount').text('5,000 JCoins');
                $('.stage-bonus').show();
            } else {
                $('.jcoins-amount').text('1,000 JCoins');
                $('.stage-bonus').hide();
            }

            // Disable button
            $(this).prop('disabled', true).text('Mengirim...');

            // Send to server
            $.ajax({
                url: jodooSurvey.ajaxUrl,
                type: 'POST',
                data: {
                    action: 'jodoo_survey_submit',
                    nonce: jodooSurvey.nonce,
                    data: surveyData
                },
                success: function (response) {
                    if (response.success) {
                        // Simpan status selesai di localStorage
                        localStorage.setItem(storageKey, 'true');

                        step4.hide();
                        stepFinish.show();
                        scrollToSurveyHeader();
                    } else {
                        alert('Gagal mengirim survey: ' + (response.data.message || 'Unknown error'));
                        $('#btn-selesai').prop('disabled', false).text('Selesai & Lihat Hasil');
                    }
                },
                error: function () {
                    alert('Terjadi kesalahan koneksi.');
                    $('#btn-selesai').prop('disabled', false).text('Selesai & Lihat Hasil');
                }
            });
        });

        // ================================
        // FINISH → POPUP
        // ================================
        $('#btn-klaim').on('click', function () {
            popupSuccess.css('display', 'flex');
        });

        $('#popup-close').on('click', function () {
            popupSuccess.hide();
        });

        popupSuccess.on('click', function (e) {
            if (e.target === this) popupSuccess.hide();
        });

    });

})(jQuery);
