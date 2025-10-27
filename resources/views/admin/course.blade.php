@extends('layouts.user.base')

@section('title', 'Manage Course')

@section('content')
    <div class="pagetitle">
        <h1>Manage Course</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                <li class="breadcrumb-item active">Manage Course</li>
            </ol>
        </nav>
    </div><!-- End Page Title -->

    <section class="section">
        <div class="row">
            <div class="col-lg-12">
                <div class="d-flex justify-content-end my-3">
                    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal">
                        Add Course
                    </button>
                </div>
                @include('component.admin.course_add_modal')

                <div class="card">
                    <div class="card-body" style="overflow-x:auto">
                        <h5 class="card-title">Course</h5>
                        <!-- Hide the simple-datatables built-in search box on this page -->
                        <style>
                            /* Scope to this card to avoid hiding search on other pages */
                            .card-body .dataTable-top .dataTable-search { display: none !important; }
                        </style>

                        <!-- Simple filters -->
                        <div class="row mb-3">
                            <div class="col-md-5">
                                <label class="form-label">Filter by course title</label>
                                <input id="filterCourseName" class="form-control" placeholder="Type course title..." />
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Filter from (YYYY-MM-DD)</label>
                                <input id="filterFrom" type="date" class="form-control" />
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">Filter to (YYYY-MM-DD)</label>
                                <input id="filterTo" type="date" class="form-control" />
                            </div>
                            <div class="col-md-1 d-flex align-items-end">
                                <button id="clearCourseFilters" class="btn btn-secondary w-100">Clear</button>
                            </div>
                        </div>

                        <!-- Grouping filters (materi / penilaian / feedback / sertifikasi) -->
                        <div class="row mb-3">
                            <div class="col-md-12">
                                <label class="form-label">Group by content</label>
                                <div class="d-flex gap-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" value="1" id="filterGroupMateri">
                                        <label class="form-check-label" for="filterGroupMateri">Materi pembelajaran (e.g. P1a Modul Instalasi, P2a Pengenalan Tools)</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" value="1" id="filterGroupAssessment">
                                        <label class="form-check-label" for="filterGroupAssessment">Penilaian / Ujian (e.g. Pretest, Posttest, P2b Task)</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" value="1" id="filterGroupFeedback">
                                        <label class="form-check-label" for="filterGroupFeedback">Umpan balik & Hasil (Feedback P1/P2, Hasil Review Tools)</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" value="1" id="filterGroupCertificate">
                                        <label class="form-check-label" for="filterGroupCertificate">Sertifikasi (Certificate of Completion)</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Table with stripped rows -->
                        <table class="table" id="userDataTable">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Title</th>
                                    <th>Description</th>
                                    <!-- <th>Image</th> -->
                                    <th>Start Date</th>
                                    <th>End Date</th>
                                    <th>Price</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>
                        <!-- End Table with stripped rows -->
                        @include('component.admin.course_edit_modal')
                    </div>
                </div>

            </div>
        </div>

        <!-- Delete Confirmation Modal -->
        <div class="modal fade" id="deleteConfirmationModal" tabindex="-1" aria-labelledby="deleteConfirmationModalLabel"
            aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="deleteConfirmationModalLabel">Delete Course</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <!-- Hidden input to store course ID -->
                        <input type="hidden" id="courseIdToDelete">
                        <p>Are you sure to delete <span id="coursenameToDelete"></span> course ?</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="button" class="btn btn-danger" onclick="deleteCourse()">Delete</button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script>
        document.addEventListener("DOMContentLoaded", () => {
            getData();
        });
    const apiUrl = '{{ config('app.api_url') }}';
    const url = '{{ config('app.app_url') }}'
    const accessToken = '{{ session('token') }}';

    let allCourses = [];

        function getData() {
            axios.get(apiUrl + '/product', {
                    headers: {
                        'Authorization': `Bearer ${accessToken}`
                    }
                })
                .then(response => {
                    const data = response.data;
                    if (data.success) {
                        allCourses = data.data || [];
                        console.log(allCourses)
                        applyFilters();
                    } else {
                        console.error(data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                });
        }

        function applyFilters() {
            const nameFilter = (document.getElementById('filterCourseName').value || '').toLowerCase();
            const fromFilter = (document.getElementById('filterFrom').value || '');
            const toFilter = (document.getElementById('filterTo').value || '');

            // grouping checkboxes
            const gMateri = document.getElementById('filterGroupMateri') ? document.getElementById('filterGroupMateri').checked : false;
            const gAssessment = document.getElementById('filterGroupAssessment') ? document.getElementById('filterGroupAssessment').checked : false;
            const gFeedback = document.getElementById('filterGroupFeedback') ? document.getElementById('filterGroupFeedback').checked : false;
            const gCertificate = document.getElementById('filterGroupCertificate') ? document.getElementById('filterGroupCertificate').checked : false;

            const anyGroupSelected = gMateri || gAssessment || gFeedback || gCertificate;

            // helper to extract topic titles from a course object (tolerant lookup)
            function extractTopicTitles(course) {
                const possible = course.topics || course.p_topics || course.topics_list || course.product_topics || course.topics || null;
                let titles = [];
                if (Array.isArray(possible)) {
                    titles = possible.map(t => {
                        if (typeof t === 'string') return t;
                        return (t.title || t.name || t.topic_name || '').toString();
                    }).filter(Boolean);
                }
                return titles.map(s => s.toLowerCase());
            }

            // keywords per group (lowercase)
            const materiKeys = ['p1a', 'p1', 'modul instalasi', 'p2a', 'pengenalan tools', 'modul'];
            const assessmentKeys = ['pretest', 'posttest', 'p2b', 'task', 'test', 'quiz', 'evaluation'];
            const feedbackKeys = ['feedback', 'hasil', 'review', 'hasil review'];
            const certificateKeys = ['certificate', 'certificate of completion', 'sertifikat', 'completion'];

            function matchAny(strLower, keys) {
                return keys.some(k => strLower.includes(k));
            }

            const filtered = allCourses.filter(c => {
                // filter by title substring
                if (nameFilter) {
                    const title = (c.p_judul || c.p_deskripsi || '').toLowerCase();
                    if (!title.includes(nameFilter)) return false;
                }

                // filter by date period (start/end)
                if (fromFilter) {
                    const courseStart = c.p_start_date || c.p_created_date || null;
                    if (!courseStart) return false;
                    const cs = courseStart.split(' ')[0];
                    if (cs < fromFilter) return false;
                }
                if (toFilter) {
                    const courseEnd = c.p_end_date || c.p_start_date || c.p_created_date || null;
                    if (!courseEnd) return false;
                    const ce = courseEnd.split(' ')[0];
                    if (ce > toFilter) return false;
                }

                // grouping filters: if any group selected, course must match at least one selected group
                if (anyGroupSelected) {
                    const topicTitles = extractTopicTitles(c);
                    // also prepare a fallback string from course title/description
                    const fallback = ((c.p_judul || '') + ' ' + (c.p_deskripsi || '')).toLowerCase();

                    let hasMateri = false;
                    let hasAssessment = false;
                    let hasFeedback = false;
                    let hasCertificate = false;

                    // check topics first
                    if (topicTitles.length > 0) {
                        const joined = topicTitles.join(' ');
                        hasMateri = matchAny(joined, materiKeys);
                        hasAssessment = matchAny(joined, assessmentKeys);
                        hasFeedback = matchAny(joined, feedbackKeys);
                        hasCertificate = matchAny(joined, certificateKeys);
                    } else {
                        // fallback to title/description
                        hasMateri = matchAny(fallback, materiKeys);
                        hasAssessment = matchAny(fallback, assessmentKeys);
                        hasFeedback = matchAny(fallback, feedbackKeys);
                        hasCertificate = matchAny(fallback, certificateKeys);
                    }

                    // determine if the course satisfies at least one selected group
                    let ok = false;
                    if (gMateri && hasMateri) ok = true;
                    if (gAssessment && hasAssessment) ok = true;
                    if (gFeedback && hasFeedback) ok = true;
                    if (gCertificate && hasCertificate) ok = true;

                    if (!ok) return false;
                }

                return true;
            });

            updateTable(filtered);
        }

        // wire filter inputs
        document.addEventListener('DOMContentLoaded', function() {
            const nameInput = document.getElementById('filterCourseName');
            const fromInput = document.getElementById('filterFrom');
            const toInput = document.getElementById('filterTo');
            const clearBtn = document.getElementById('clearCourseFilters');
            const gMateri = document.getElementById('filterGroupMateri');
            const gAssessment = document.getElementById('filterGroupAssessment');
            const gFeedback = document.getElementById('filterGroupFeedback');
            const gCertificate = document.getElementById('filterGroupCertificate');

            if (nameInput) nameInput.addEventListener('input', applyFilters);
            if (fromInput) fromInput.addEventListener('change', applyFilters);
            if (toInput) toInput.addEventListener('change', applyFilters);
            if (gMateri) gMateri.addEventListener('change', applyFilters);
            if (gAssessment) gAssessment.addEventListener('change', applyFilters);
            if (gFeedback) gFeedback.addEventListener('change', applyFilters);
            if (gCertificate) gCertificate.addEventListener('change', applyFilters);
            if (clearBtn) clearBtn.addEventListener('click', function() {
                if (nameInput) nameInput.value = '';
                if (fromInput) fromInput.value = '';
                if (toInput) toInput.value = '';
                if (gMateri) gMateri.checked = false;
                if (gAssessment) gAssessment.checked = false;
                if (gFeedback) gFeedback.checked = false;
                if (gCertificate) gCertificate.checked = false;
                applyFilters();
            });
        });

        function updateTable(Data) {
            const tableBody = document.querySelector('.table tbody');
            tableBody.innerHTML = '';

            Data.forEach((d, index) => {
                const row = document.createElement('tr');
                row.innerHTML = `
            <td>${index + 1}</td>
            <td>${d.p_judul}</td>
            <td>${d.p_deskripsi}</td>
            <td>${d.p_start_date != null ? d.p_start_date : '-' }</td>
            <td>${d.p_end_date != null ? d.p_end_date : '-' }</td>
            <td>IDR ${Number(d.p_harga).toLocaleString()}</td>
            <td style='text-align: left'>${d.p_status == '0' ? '<span class="badge rounded-pill bg-danger">Hide</span>' : '<span class="badge rounded-pill bg-success">Show</span>'}</td>
            <td>
                
                <button class="btn btn-warning btn-sm" onclick="getCourseById('${d.p_id}')">Edit</button>
                <button class="btn btn-danger btn-sm" onclick="deleteCourseConfirmation('${d.p_id}', '${d.p_judul}')">Hapus</button>
                <a class="btn btn-info btn-sm mt-1" href="{{ url('admin/course/topic') }}/${d.p_id}">Topic</a>
                <a class="btn btn-secondary btn-sm mt-1" href="{{ url('admin/view_course') }}/${d.p_id}">View</a>
            </td>
        `;
                tableBody.appendChild(row);
            });
            const dataTable = new simpleDatatables.DataTable('#userDataTable');
        }

        function displayEditGroupModal(courseData) {
            const editCourseModal = new bootstrap.Modal(document.getElementById('editCourseModal'));
            populateEditGroupForm(courseData);
            editCourseModal.show();
        }

        function populateEditGroupForm(courseData) {
            document.getElementById('edit_p_id').value = courseData.p_id;
            document.getElementById('edit_p_judul').value = courseData.p_judul;
            document.getElementById('edit_p_deskripsi').value = courseData.p_deskripsi;
            document.getElementById('edit_p_start_date').value = courseData.p_start_date;
            document.getElementById('edit_p_end_date').value = courseData.p_end_date;
            document.getElementById('edit_p_harga').value = courseData.p_harga;
            document.getElementById('edit_p_status').value = courseData.p_status;

            const logoPreviewImg = document.querySelector('#editLogoPreview img');
            if (courseData.p_img) {
                logoPreviewImg.src = `${url}/public/${courseData.p_img}`;
                document.querySelector('#editLogoPreview').classList.remove('d-none');
            }
        }

        document.getElementById('p_img').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                if (file.size > 2 * 1024 * 1024) {
                    alert('File size must be less than 2MB');
                    this.value = '';
                    return;
                }

                const reader = new FileReader();
                const preview = document.getElementById('logoPreview');
                const previewImg = preview.querySelector('img');

                reader.onload = function(e) {
                    previewImg.src = e.target.result;
                    preview.classList.remove('d-none');
                }

                reader.readAsDataURL(file);
            }
        });

        document.getElementById('edit_p_img').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                if (file.size > 2 * 1024 * 1024) {
                    alert('File size must be less than 2MB');
                    this.value = '';
                    return;
                }

                const reader = new FileReader();
                const previewImg = document.querySelector('#editLogoPreview img');

                reader.onload = function(e) {
                    previewImg.src = e.target.result;
                }

                reader.readAsDataURL(file);
            }
        });

        function getCourseById(id) {
            axios.get(apiUrl + `/product/${id}`, {
                    headers: {
                        'Authorization': `Bearer ${accessToken}`
                    }
                })
                .then(response => {
                    const data = response.data;
                    console.log(data)
                    if (data.success) {
                        displayEditGroupModal(data.data);
                    } else {
                        console.error(data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                });
        }


        function updateCourse() {
            const dateTime = new Date().toISOString().split('T'); // ["YYYY-MM-DD", "HH:mm:ss.sssZ"]
            const formattedDateTime = `${dateTime[0]} ${dateTime[1].split('.')[0]}`; //hapus milidetik
            
            document.getElementById('edit_p_modified_date').value = formattedDateTime; //dummy

            const form = document.getElementById('editCourseForm');
            if (!form.checkValidity()) {
                form.classList.add('was-validated');
                return;
            }

            const formData = new FormData(form);
            const courseId = document.getElementById('edit_p_id').value; // Get the ID

            axios.post(apiUrl + `/product/${courseId}?_method=PUT`, formData, {
                    headers: {
                        'Authorization': `Bearer ${accessToken}`,
                        'Content-Type': 'multipart/form-data'
                    }
                })
                .then(response => {
                    const data = response.data;
                    if (data.success) {
                        console.log('Course updated successfully.');
                        var myModalEl = document.getElementById('editCourseModal');
                        var modal = bootstrap.Modal.getInstance(myModalEl)
                        modal.hide();
                        getData();
                    } else {
                        console.error('Updating course failed:', data.message);
                    }
                })
                .catch(error => {
                    if (error.response && error.response.data) {
                        const errors = error.response.data;
                        console.error('Validation errors:', errors);
                    } else {
                        console.error('Error:', error);
                    }
                });
        }

        function addCourse() {
            const form = document.getElementById('addCourseForm');

            const dateTime = new Date().toISOString().split('T'); // ["YYYY-MM-DD", "HH:mm:ss.sssZ"]
            const formattedDateTime = `${dateTime[0]} ${dateTime[1].split('.')[0]}`; //hapus milidetik

            document.getElementById('p_jenis').value = 'course';
            document.getElementById('p_id_lms').value = '1'; //dummy
            document.getElementById('p_url_lms').value = 'https://'; //dummy
            document.getElementById('p_created_date').value = formattedDateTime; //dummy


            if (!form.checkValidity()) {
                form.classList.add('was-validated');
                return;
            }

            const formData = new FormData(form);

            axios.post(apiUrl + '/product', formData, {
                    headers: {
                        'Authorization': `Bearer ${accessToken}`,
                        'Content-Type': 'multipart/form-data'
                    }
                })
                .then(response => {
                    const data = response.data;
                    if (data.success) {
                        console.log('Course added successfully.');
                        form.reset();
                        document.getElementById('logoPreview').classList.add('d-none');
                        var myModalEl = document.getElementById('exampleModal');
                        var modal = bootstrap.Modal.getInstance(myModalEl)
                        modal.hide();
                        getData();
                    } else {
                        console.error('Adding group failed:', data.message);
                    }
                })
                .catch(error => {
                    if (error.response && error.response.data) {
                        const errors = error.response.data;
                        console.error('Validation errors:', errors);
                    } else {
                        console.error('Error:', error);
                    }
                });
        }


        function deleteCourseConfirmation(courseId, courseName) {
            document.getElementById('courseIdToDelete').value = courseId;
            document.getElementById('coursenameToDelete').textContent = courseName;
            const deleteConfirmationModal = new bootstrap.Modal(document.getElementById('deleteConfirmationModal'));
            deleteConfirmationModal.show();
        }

        function deleteCourse() {
            const courseId = document.getElementById('courseIdToDelete').value;

            axios.delete(apiUrl + `/product/${courseId}`, {
                    headers: {
                        'Authorization': `Bearer ${accessToken}`
                    }
                })
                .then(response => {
                    const data = response.data;
                    if (data.success) {
                        var myModalEl = document.getElementById('deleteConfirmationModal');
                        var modal = bootstrap.Modal.getInstance(myModalEl)
                        modal.hide();
                        getData();
                    } else {
                        console.error(data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                });
        }

        
    </script>

@endsection
