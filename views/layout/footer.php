</div> </div> <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap4.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>

<script>
  $(document).ready(function () {
    // Mengaktifkan fitur tabel otomatis (Sorting, Pagination, Search)
    if (!$.fn.DataTable.isDataTable('#tabelData')) {
        $('#tabelData').DataTable({ 
            "paging": true, 
            "ordering": true, 
            "info": true 
        });
    }
  });
</script>
</body>
</html>