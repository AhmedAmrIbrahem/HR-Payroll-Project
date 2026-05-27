<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script src="{{asset('assets/vendor/libs/popper/popper.js')}}"></script>
<script src="{{asset('assets/vendor/js/bootstrap.js')}}"></script>
<script src="{{asset('assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js')}}"></script>
<script src="{{asset('assets/vendor/js/menu.js')}}"></script>

<script src="{{asset('assets/vendor/libs/apex-charts/apexcharts.js')}}"></script>

<script src="{{asset('assets/js/main.js')}}"></script>

<script src="{{asset('assets/js/dashboards-analytics.js')}}"></script>

<script async defer src="https://buttons.github.io/buttons.js"></script>

<script>
    $(document).ready(function () {
        $('select[name="Grade_id"]').on('change', function () {
            var Grade_id = $(this).val();
            if (Grade_id) {
                $.ajax({
                    url: "{{ URL::to('Get_classrooms') }}/" + Grade_id,
                    type: "GET",
                    dataType: "json",
                    success: function (data) {
                        $('select[name="Classroom_id"]').empty();
                        $('select[name="Classroom_id"]').append('<option selected disabled >{{trans('Parent_trans.Choose')}}...</option>');
                        $.each(data, function (key, value) {
                            $('select[name="Classroom_id"]').append('<option value="' + key + '">' + value + '</option>');
                        });
                    },
                });
            } else {
                console.log('AJAX load did not work');
            }
        });
    });
</script>

<script>
    $(document).ready(function () {
        $('select[name="Classroom_id"]').on('change', function () {
            var Classroom_id = $(this).val();
            if (Classroom_id) {
                $.ajax({
                    url: "{{ URL::to('Get_Sections') }}/" + Classroom_id,
                    type: "GET",
                    dataType: "json",
                    success: function (data) {
                        $('select[name="section_id"]').empty();
                        $.each(data, function (key, value) {
                            $('select[name="section_id"]').append('<option value="' + key + '">' + value + '</option>');
                        });
                    },
                });
            } else {
                console.log('AJAX load did not work');
            }
        });
    });
</script>

<script>
    $(document).ready(function () {
        $('select[name="Grade_id_new"]').on('change', function () {
            var Grade_id = $(this).val();
            if (Grade_id) {
                $.ajax({
                    url: "{{ URL::to('Get_classrooms') }}/" + Grade_id,
                    type: "GET",
                    dataType: "json",
                    success: function (data) {
                        $('select[name="Classroom_id_new"]').empty();
                        $('select[name="Classroom_id_new"]').append('<option selected disabled >{{trans('Parent_trans.Choose')}}...</option>');
                        $.each(data, function (key, value) {
                            $('select[name="Classroom_id_new"]').append('<option value="' + key + '">' + value + '</option>');
                        });
                    },
                });
            } else {
                console.log('AJAX load did not work');
            }
        });
    });
</script>

<script>
    $(document).ready(function () {
        $('select[name="Classroom_id_new"]').on('change', function () {
            var Classroom_id = $(this).val();
            if (Classroom_id) {
                $.ajax({
                    url: "{{ URL::to('Get_Sections') }}/" + Classroom_id,
                    type: "GET",
                    dataType: "json",
                    success: function (data) {
                        $('select[name="section_id_new"]').empty();
                        $.each(data, function (key, value) {
                            $('select[name="section_id_new"]').append('<option value="' + key + '">' + value + '</option>');
                        });
                    },
                });
            } else {
                console.log('AJAX load did not work');
            }
        });
    });
</script>

<script>
    document.getElementById('date_of_birth').addEventListener('change', function() {
        const dob = new Date(this.value);
        const today = new Date();

        if (isNaN(dob.getTime())) return;

        let age = today.getFullYear() - dob.getFullYear();
        const monthDiff = today.getMonth() - dob.getMonth();

        if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < dob.getDate())) {
            age--;
        }

        document.getElementById('age').value = age;
    });
</script>

<script>
    $(document).ready(function () {
        let oldSection = "{{ old('section_id') }}";
        let oldSpecialization = "{{ old('specialization_id') }}";

        function loadSpecializations(sectionId, selectedId = null) {
            let specializationSelect = $('#specialization_id');

            specializationSelect.empty();
            specializationSelect.append('<option disabled selected>{{ trans("employee.loading") }}...</option>');

            if (sectionId) {
                $.ajax({
                    url: '/get-specializations/' + sectionId,
                    type: "GET",
                    dataType: "json",
                    success: function (data) {
                        specializationSelect.empty();
                        specializationSelect.append('<option disabled selected>{{ trans("employee.select_Specialization") }}</option>');

                        $.each(data, function (key, value) {
                            let selected = (selectedId == value.id) ? 'selected' : '';
                            specializationSelect.append(
                                '<option value="' + value.id + '" ' + selected + '>' +
                                value.name +
                                '</option>'
                            );
                        });
                    },
                    error: function () {
                        alert('Error fetching specializations!');
                    }
                });
            }
        }

        $('#section_id').on('change', function () {
            let sectionId = $(this).val();
            loadSpecializations(sectionId);
        });

        if (oldSection) {
            $('#section_id').val(oldSection).trigger('change');
            setTimeout(function () {
                loadSpecializations(oldSection, oldSpecialization);
            }, 300);
        }
    });
</script>


