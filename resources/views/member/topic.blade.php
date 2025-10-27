@extends('layouts.user.base')

@section('title', 'Topic')

<style>
    .card-body h4 {
        margin-left: 20px;
        color: #0f6fc5;
    }

    #accordion-container {
        margin: 20px;
        color: #0f6fc5;
    }

    .accordion-header {
        padding: 10px;
        cursor: pointer;
        font-size: 1.25rem;
        font-weight: 600;
        display: flex;
        align-items: center;
        border-top: 1px solid rgba(0, 0, 0, 0.2);
    }

    .accordion-body {
        background-color: #f9f9f9;
        padding: 0 15px 0 15px !important;
    }

    .accordion-body ul {
        list-style-type: none;
        padding: 0;
    }

    .accordion-body li {
        padding: 6px 0;
    }

    .accordion-header .icon {
        transition: transform 0.3s;
        margin-right: 10px;
    }

    .accordion-header.active .icon {
        transform: rotate(90deg);
    }

    .accordion-body li a {
        display: flex;
        align-items: center;
        text-decoration: none;
    }

    .accordion-body li a img {
        width: 18px;
        height: 18px;
        margin-right: 15px;
    }

    .accordion-body li a span {
        font-size: 17px;
        color: #0f6fc5;
    }

    .btn-group .btn.active {
        background-color: #0f6fc5;
        color: #fff;
        border-color: #0f6fc5;
    }
</style>

@section('content')
    <div class="pagetitle">
        <h1 id="course_title"></h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('member/course') }}">My Course</a></li>
                <li class="breadcrumb-item active" id="course_title2"></li>
            </ol>
        </nav>
    </div><!-- End Page Title -->

    <section class="section">
      <div class="row">
        <div class="col-lg-12">
          <div class="card">
            <div class="card-body">
            <h4 class="card-title">Course</h4>

            <!-- Simple grouping controls (visible, single instance) -->
            <div id="simple-group-controls" style="margin:8px 20px 12px 20px;">
                <div class="btn-group" role="group" aria-label="Grouping buttons">
                    <button type="button" class="btn btn-outline-primary btn-sm group-btn active" data-cat="all">All</button>
                    <button type="button" class="btn btn-outline-primary btn-sm group-btn" data-cat="materi">Materi</button>
                    <button type="button" class="btn btn-outline-primary btn-sm group-btn" data-cat="assessment">Penilaian</button>
                    <button type="button" class="btn btn-outline-primary btn-sm group-btn" data-cat="feedback">Feedback</button>
                    <button type="button" class="btn btn-outline-primary btn-sm group-btn" data-cat="certificate">Sertifikat</button>
                </div>
            </div>

            <div id="accordion-container">
                <!-- Accordion items will be dynamically added here -->
            </div>

            </div>
          </div>
        </div>
      </div>
    </section>
@endsection

<!-- silahkan isi dengan java script -->
<script>
    const apiUrl = '{{ config('app.api_url') }}';
    const url = '{{ config('app.app_url') }}'
    const accessToken = '{{ session('token') }}';
    const accessMember = '{{ session('usermember') }}';
    const userId = '{{ session('userid') }}';

    const courseId = @json($id);

    window.onload = function() {
        getCourseById(courseId);
        getData(courseId);
        // getFeedBackByCourseId(courseId, userId);
        // getBalance();
    };

    // Lightweight category detector for subtopics (used by simple grouping)
    function determineCategory(subtopic) {
        const jenis = (subtopic.st_jenis || '').toLowerCase();
        const name = (subtopic.st_name || '').toLowerCase();

        if (name.includes('p1a modul') || name.includes('p2a pengenalan') || jenis.includes('modul') || name.includes('modul')) return 'materi';
        if (name.includes('pretest') || name.includes('posttest') || name.includes('p2b task') || name.includes('task') || jenis.includes('test') || jenis.includes('task')) return 'assessment';
        if (name.includes('feedback') || name.includes('hasil review') || jenis.includes('feedback')) return 'feedback';
        if (name.includes('certificate') || jenis.includes('certificate') || name.includes('sertifikat') || name.includes('sertifikasi')) return 'certificate';

        return 'materi';
    }

    function getCourseById(id) {
        axios.get(apiUrl + `/product/${id}`, {
                headers: {
                    'Authorization': `Bearer ${accessToken}`
                }
            })
            .then(response => {
                const data = response.data;
                if (data.success) {
                    displayCourse(data.data);
                } else {
                    console.error(data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
            });
    }

    function displayCourse(courseData) {
        const t = document.getElementById('course_title');
        const t2 = document.getElementById('course_title2');
        if (t) t.innerHTML = courseData.p_judul;
        if (t2) t2.innerHTML = courseData.p_judul;
    }

    function getData(id) {
        axios.get(apiUrl + `/topic-subtopic/${id}`, {
                headers: {
                    'Authorization': `Bearer ${accessToken}`
                }
            })
            .then(response => {
                const data = response.data;
                if (data.success) {
                    const topics = data.data;
                    const container = document.getElementById('accordion-container');
                    container.innerHTML = '';

                    topics.forEach((topic, index) => {
                        // Create accordion header
                        const header = document.createElement('div');
                        header.classList.add('accordion-header');
                        header.innerHTML = `
                                <span class="icon"><i class="bi bi-caret-right-fill"></i></span>
                                <span>${topic.t_name}</span>
                            `;
                        header.addEventListener('click', () => toggleAccordion(index));

                        // Create accordion body
                        const body = document.createElement('div');
                        body.classList.add('accordion-body');
                        body.style.display = 'none'; // Initially hidden
                        const list = document.createElement('ul');

                        // Add subtopics to the list and annotate data-category for simple grouping
                        topic.subtopics.forEach(subtopic => {
                            const cat = determineCategory(subtopic);
                            let icon = '{{asset('public/assets/img/doc-checkmark.png')}}';
                            let href = `{{ url('member/course/topic') }}/${courseId}/${subtopic.st_id}`;
                            if (subtopic.st_jenis == 'Task Collection') icon = '{{asset('public/assets/img/hand.png')}}';
                            if (subtopic.st_jenis == 'Modul') icon = '{{asset('public/assets/img/office-material.png')}}';
                            if (subtopic.st_jenis == 'Certificate') { icon = '{{asset('public/assets/img/certificate-icon.png')}}'; href = `{{ url('member/certificate') }}/${courseId}/${subtopic.st_id}`; }

                            const li = document.createElement('li');
                            li.setAttribute('data-category', cat);
                            li.innerHTML = `<a href="${href}"><img src="${icon}"><span>${subtopic.st_name}</span></a>`;
                            list.appendChild(li);
                        });

                        body.appendChild(list);

                        // Append the header and body to the container
                        container.appendChild(header);
                        container.appendChild(body);
                    });

                    function toggleAccordion(index) {
                        const header = container.children[index * 2]; // Get the corresponding header
                        const body = container.children[index * 2 + 1]; // Get the corresponding body
                        body.style.display = (body.style.display === 'none' || body.style.display === '') ? 'block' : 'none';
                        header.classList.toggle('active');
                    }

                    // Simple grouping: button handlers
                    const groupButtons = document.querySelectorAll('.group-btn');
                    function setActiveButton(btn) {
                        groupButtons.forEach(b => b.classList.remove('active'));
                        btn.classList.add('active');
                    }

                    groupButtons.forEach(btn => {
                        btn.addEventListener('click', function() {
                            const cat = this.getAttribute('data-cat');
                            setActiveButton(this);
                            // show/hide items
                            const lists = container.querySelectorAll('.accordion-body ul');
                            lists.forEach(ul => {
                                ul.querySelectorAll('li').forEach(li => {
                                    if (cat === 'all') {
                                        li.style.display = '';
                                    } else {
                                        li.style.display = (li.getAttribute('data-category') === cat) ? '' : 'none';
                                    }
                                });
                            });
                        });
                    });
                } else {
                    console.error(data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
            });
    }
</script>
