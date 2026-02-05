<?php

?>
    </div>
    
    <footer class="mt-auto py-3 text-center text-muted">
        <div class="container">
            <small>
                &copy; <?php echo date('Y'); ?> <?php echo defined('APP_NAME') ? APP_NAME : 'Pharmacy System'; ?>. All rights reserved.<br>
                Copyright is Mohamed Abdullahi Abdi 612792498
            </small>
        </div>
    </footer>
</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
    $(document).ready(function() {
        $('#sidebarCollapse').on('click', function() {
            $('#sidebar').toggleClass('active');
        });

        $('.select2').each(function() {
            let $select = $(this);
            let $parent = $select.closest('.modal');
            $select.select2({
                theme: 'bootstrap-5',
                dropdownParent: $parent.length ? $parent : $(document.body)
            });
        });

        $(document).click(function(event) {
            if (!$(event.target).closest('#sidebar, #sidebarCollapse').length) {
                if ($('#sidebar').hasClass('active')) {
                    $('#sidebar').removeClass('active');
                }
            }
        });

        
        $(document).on('input', 'input[name*="name"], input[id*="name"], input[placeholder*="Name"], .validate-text', function() {
            let value = $(this).val();
            let cleaned = value.replace(/[^a-zA-Z\s]/g, '');
            if (value !== cleaned) {
                $(this).val(cleaned);
            }
        });

        $(document).on('input', 'input[name*="phone"], input[name*="qty"], input[name*="quantity"], input[name*="price"], input[name*="amount"], input[id*="phone"], .validate-number', function() {
            let value = $(this).val();
            
            if ($(this).attr('name').includes('price') || $(this).attr('name').includes('amount')) {
                 let cleaned = value.replace(/[^0-9.]/g, '');
                 let parts = cleaned.split('.');
                 if (parts.length > 2) {
                     cleaned = parts[0] + '.' + parts.slice(1).join('');
                 }
                 if (value !== cleaned) {
                     $(this).val(cleaned);
                 }
            } else {
                let cleaned = value.replace(/[^0-9]/g, '');
                if (value !== cleaned) {
                    $(this).val(cleaned);
                }
            }
        });

        // Prevent pasting non-allowed characters
        $(document).on('paste', 'input', function(e) {
            let input = $(this);
            setTimeout(function() {
                input.trigger('input');
            }, 0);
        });
    });
</script>

</body>
</html>
