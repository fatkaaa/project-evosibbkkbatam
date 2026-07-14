<x-layout>
    <x-slot:title>{{ $title }}</x-slot:title>

    <!-- Judul Halaman -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h4 class="mb-0 text-gray-800">Dasbor</h4>
        <div class="d-flex">
            <button id="sendEmailsBtn" class="btn btn-sm btn-info shadow-sm mr-2">
                <i class="fas fa-envelope fa-sm text-white-50 mr-1"></i> Kirim Email
            </button>
            <a href="{{ route('dashboard.generate-pdf') }}" target="_blank" class="btn btn-sm btn-danger shadow-sm">
                <i class="fas fa-file-pdf fa-sm text-white-50 mr-1"></i> Buat PDF
            </a>
        </div>
    </div>

    @include('dashboard.components.card')
    @include('dashboard.components.chart')

    <!-- Tampilan Mobile -->
    <div class="d-block d-sm-none text-center mb-4">
        <div class="btn-group" role="group">
            <a href="{{ route('dashboard.generate-pdf') }}" target="_blank" class="btn btn-danger">
                <i class="fas fa-file-pdf mr-1"></i> PDF
            </a>
            <button id="sendEmailsBtnMobile" class="btn btn-info">
                <i class="fas fa-envelope mr-1"></i> Email
            </button>
        </div>
    </div>

    <!-- Modal Konfirmasi Email -->
    <div class="modal fade" id="emailConfirmationModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Kirim Laporan Email</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <div class="modal-body">
                    <div class="form-group">
                        <div class="custom-control custom-radio">
                            <input type="radio" id="sendToAll" name="sendOption" class="custom-control-input"
                                value="all" checked>
                            <label class="custom-control-label" for="sendToAll">Kirim ke semua pemilih dan admin</label>
                        </div>
                        <div class="custom-control custom-radio mt-2">
                            <input type="radio" id="sendToSingle" name="sendOption" class="custom-control-input"
                                value="single">
                            <label class="custom-control-label" for="sendToSingle">Kirim ke email tertentu</label>
                        </div>
                    </div>

                    <div class="form-group d-none" id="singleEmailField">
                        <label for="singleEmail">Alamat email:</label>
                        <input type="email" class="form-control" id="singleEmail" placeholder="Masukkan alamat email">
                    </div>

                    <p id="confirmationText">Ini akan mengirimkan laporan pemungutan suara ke semua pemilih dan admin.
                        Lanjutkan?</p>

                    <div class="progress d-none" id="emailProgress">
                        <div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar"
                            style="width: 0%"></div>
                    </div>
                    <div id="emailResult" class="mt-2"></div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-primary" id="confirmSendEmails">Kirim Email</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            // Toggle visibilitas input email tunggal
            $('input[name="sendOption"]').change(function() {
                if ($(this).val() === 'single') {
                    $('#singleEmailField').removeClass('d-none');
                    $('#confirmationText').text(
                        'Ini akan mengirimkan laporan pemungutan suara ke email yang ditentukan. Lanjutkan?'
                    );
                } else {
                    $('#singleEmailField').addClass('d-none');
                    $('#confirmationText').text(
                        'Ini akan mengirimkan laporan pemungutan suara ke semua pemilih dan admin. Lanjutkan?'
                    );
                }
            });

            // Tampilkan modal
            $('#sendEmailsBtn, #sendEmailsBtnMobile').click(function() {
                $('#emailProgress').addClass('d-none').find('.progress-bar').css('width', '0%');
                $('#emailResult').html('');
                $('#confirmSendEmails').prop('disabled', false);
                $('#emailConfirmationModal').modal('show');
            });

            // Konfirmasi kirim email
            $('#confirmSendEmails').click(function() {
                const sendOption = $('input[name="sendOption"]:checked').val();
                const singleEmail = $('#singleEmail').val();

                // Validasi email jika pilih tunggal
                if (sendOption === 'single' && !singleEmail) {
                    $('#emailResult').html(
                        '<div class="alert alert-warning">Silakan masukkan alamat email yang valid.</div>'
                    );
                    return;
                }

                $(this).prop('disabled', true);
                $('#emailProgress').removeClass('d-none');
                $('#emailProgress .progress-bar').css('width', '50%');
                $('#emailResult').html(
                    '<div class="alert alert-info">Mengirim email... Mohon tunggu.</div>');

                $.ajax({
                    url: '{{ route('dashboard.send-report-emails') }}',
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        sendOption: sendOption,
                        singleEmail: singleEmail
                    },
                    success: function(response) {
                        $('#emailProgress .progress-bar').css('width', '100%');
                        $('#emailResult').html('<div class="alert alert-success">' + response
                            .message + '</div>');
                        $('#confirmSendEmails').prop('disabled', false);
                    },
                    error: function(xhr) {
                        $('#emailProgress .progress-bar').css('width', '100%');
                        $('#emailResult').html('<div class="alert alert-danger">Kesalahan: ' + (
                                xhr
                                .responseJSON?.message || 'Terjadi masalah') +
                            '</div>');
                        $('#confirmSendEmails').prop('disabled', false);
                    }
                });
            });
        });
    </script>
</x-layout>
