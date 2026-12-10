
<div class="mx-auto" style="max-width: 750px;">

    <h2 class="text-center mb-4 fw-bold">
        BORANG PERMOHONAN CUTI
    </h2>

    <div class="card shadow-sm">

        <div class="card-body p-4">

            <form action="proses.php" method="POST">

                <div class="mb-3">
                    <label class="form-label">
                        Nama Pemohon
                    </label>

                    <input type="text"
                           name="nama"
                           class="form-control"
                           placeholder="Masukkan nama pemohon"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">
                        No. Pendaftaran
                    </label>

                    <input type="text"
                           name="no_pendaftaran"
                           class="form-control"
                           placeholder="Masukkan nombor pendaftaran"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">
                        Kelas
                    </label>

                    <input type="text"
                           name="kelas"
                           class="form-control"
                           placeholder="Contoh: DIT4C"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">
                        Tarikh Cuti
                    </label>

                    <input type="date"
                           name="tarikh_cuti"
                           class="form-control"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">
                        Sebab Permohonan
                    </label>

                    <textarea name="sebab"
                              class="form-control"
                              rows="4"
                              placeholder="Nyatakan sebab permohonan cuti"
                              required></textarea>
                </div>

                <div class="d-grid">
                    <button type="submit"
                            class="btn btn-primary">
                        Submit
                    </button>
                </div>

            </form>

        </div>

    </div>

</div>
