<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Online Exam</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
body{background:#f4f7fb}

/* HEADER */
.exam-header{
    background:#fff;border-bottom:1px solid #e5edf7;
    padding:12px 20px;position:sticky;top:0;z-index:1000
}
.exam-logo{font-size:20px;font-weight:700;color:#0d6efd}

/* LAYOUT */
.quiz-wrapper{max-width:1200px;margin:30px auto}
.quiz-card,.palette-card{
    background:#fff;border-radius:14px;padding:25px;
    box-shadow:0 10px 25px rgba(0,0,0,.08)
}

/* TIMER */
.timer{
    background:#e7f1ff;color:#0d6efd;
    padding:6px 14px;border-radius:20px;font-weight:600
}

/* OPTIONS */
.option{
    border:1px solid #dbe5f1;padding:14px;border-radius:10px;
    margin-bottom:12px;cursor:pointer
}
.option:hover{background:#f1f6ff}

/* PALETTE */
.palette-grid{display:grid;grid-template-columns:repeat(5,1fr);gap:10px}
.q-box{
    height:38px;border-radius:8px;border:1px solid #dbe5f1;
    display:flex;align-items:center;justify-content:center;
    font-weight:600;cursor:pointer
}
.q-box.active{background:#0d6efd;color:#fff}
.q-box.attempted{background:#d1e7dd;color:#198754;border-color:#198754}
.q-box.not-attempted{background:#f8d7da;color:#dc3545;border-color:#dc3545}
.q-box.review{background:#fff3cd;color:#fd7e14;border-color:#fd7e14}

/* LEGEND */
.dot{width:10px;height:10px;border-radius:50%;display:inline-block}
.dot.blue{background:#0d6efd}
.dot.green{background:#198754}
.dot.red{background:#dc3545}
.dot.orange{background:#fd7e14}
</style>
</head>

<body>

@php
$questions = $questions->values();
@endphp

<!-- HEADER -->
<header class="exam-header d-flex justify-content-between">
    <div>
        <div class="exam-logo">Valient</div>
        <small class="text-muted">Course: {{ $course->name }}</small>
    </div>
    <div class="text-end">
        <strong>{{ auth()->user()->name ?? 'Student' }}</strong><br>
        <small class="text-muted">Online Exam</small>
    </div>
</header>

<div class="quiz-wrapper">
<div class="row g-4">

<!-- LEFT -->
<div class="col-lg-8">
<div class="quiz-card">

<div class="d-flex justify-content-between align-items-center">
    <h5>{{ $course->name }}</h5>
    <div class="timer" id="timer"></div>
</div>

<p class="text-muted" id="qCount"></p>
<h6 id="questionText"></h6>
<div id="optionsBox"></div>

<div class="d-flex justify-content-between mt-4">
    <button class="btn btn-outline-primary" id="prevBtn" onclick="prevQ()">Prev</button>
     <button class="btn btn-outline-danger d-none" id="clearBtn" onclick="clearResponse()">
        Clear Response
    </button>
    <button class="btn btn-warning" onclick="markReview()">Mark for Review</button>
    <button class="btn btn-primary" id="nextBtn" onclick="nextQ()">Save & Next</button>
    <button class="btn btn-success d-none" id="submitBtn" onclick="submitConfirm()">Submit</button>
</div>

</div>
</div>

<!-- RIGHT -->
<div class="col-lg-4">
<div class="palette-card">
<h6 class="fw-bold mb-2">Question Palette</h6>

<div class="small mb-3">
    <div><span class="dot blue me-2"></span> Current</div>
    <div><span class="dot green me-2"></span> Attempted</div>
    <div><span class="dot red me-2"></span> Not Attempted</div>
    <div><span class="dot orange me-2"></span> Marked for Review</div>
</div>

<div class="palette-grid" id="palette"></div>
</div>
</div>

</div>
</div>

<script>
/* ================= DATA ================= */
const QUESTIONS = @json($questions);
const TOTAL = QUESTIONS.length;
let currentIndex = parseInt(localStorage.getItem('current_q')) || 0;
let totalSeconds = TOTAL * 60;

/* ================= STORAGE ================= */
const getAns = () => JSON.parse(localStorage.getItem('exam_answers')) || {};
const setAns = d => localStorage.setItem('exam_answers', JSON.stringify(d));
const getRev = () => JSON.parse(localStorage.getItem('exam_review')) || {};
const setRev = d => localStorage.setItem('exam_review', JSON.stringify(d));

/* 🔥 HTML ENTITY DECODE FIX */
function decodeHTML(html){
    let txt = document.createElement('textarea');
    txt.innerHTML = html;
    return txt.value;
}

$(document).ready(function(){
    renderPalette();
    renderQuestion();
    startTimer();
});

/* ================= TIMER ================= */
function startTimer(){
    setInterval(()=>{
        totalSeconds--;
        let m=Math.floor(totalSeconds/60), s=totalSeconds%60;
        $('#timer').text(String(m).padStart(2,'0')+':'+String(s).padStart(2,'0'));
        if(totalSeconds<=0) autoSubmit();
    },1000);
}

/* ================= RENDER QUESTION ================= */
function renderQuestion(){

    let q = QUESTIONS[currentIndex];
    let answers = getAns();

    // question count
    $('#qCount').text(`Question ${currentIndex+1} of ${TOTAL}`);

    // QUESTION → HTML allowed
    $('#questionText').html(`Q${currentIndex+1}. ${q.question}`);

    // OPTIONS CLEAR
    let $box = $('#optionsBox');
    $box.empty();

    // OPTIONS → TEXT ONLY (safe for < >)
    ['option_a','option_b','option_c','option_d'].forEach(function(opt, idx){

        let $label = $('<label/>', {
            class: 'option d-block'
        });

        let $radio = $('<input/>', {
            type: 'radio',
            name: 'answer',
            checked: answers[q.id] === q[opt]
        });

        // change handler
        $radio.on('change', function(){
            saveAnswer(idx);
        });

        let $text = $('<span/>', {
            class: 'ms-2'
        }).text(q[opt]);   // 🔥 IMPORTANT LINE

        $label.append($radio).append($text);
        $box.append($label);
    });

    // BUTTON LOGIC
    if(currentIndex === TOTAL-1){
        $('#nextBtn').addClass('d-none');
        $('#submitBtn').removeClass('d-none');
    }else{
        $('#nextBtn').removeClass('d-none');
        $('#submitBtn').addClass('d-none');
    }

    $('#prevBtn').toggle(currentIndex > 0);

    updatePalette();

    // clear response button
    let qid = q.id;
    if(answers[qid] !== undefined){
        $('#clearBtn').removeClass('d-none');   // show
    }else{
        $('#clearBtn').addClass('d-none');      // hide
    }
}

function clearResponse(){

    let answers = getAns();
    let review  = getRev();

    let qid = QUESTIONS[currentIndex].id;

    // answer hatao
    delete answers[qid];

    // review bhi hata do
    delete review[qid];

    setAns(answers);
    setRev(review);

    renderQuestion();
    updatePalette();
}


/* ================= ANSWER ================= */
function saveAnswer(optionIndex){

    let answers = getAns();

    // current question
    let q = QUESTIONS[currentIndex];

    // ✅ QUESTION ID (VERY IMPORTANT)
    let questionId = q.id;

    // option key
    let optKey = ['option_a','option_b','option_c','option_d'][optionIndex];

    // option TEXT
    let answerText = q[optKey];

    // ✅ STORE AS: question_id => answer_text
    answers[questionId] = answerText;

    setAns(answers);

    // review remove
    let r = getRev();
    delete r[questionId];
    setRev(r);

    updatePalette();
}




/* ================= NAV ================= */
function nextQ(){
    if(currentIndex<TOTAL-1){
        currentIndex++;
        localStorage.setItem('current_q',currentIndex);
        renderQuestion();
    }
}
function prevQ(){
    if(currentIndex>0){
        currentIndex--;
        localStorage.setItem('current_q',currentIndex);
        renderQuestion();
    }
}
function jumpQ(i){
    currentIndex=i;
    localStorage.setItem('current_q',i);
    renderQuestion();
}

/* ================= REVIEW ================= */
function markReview(){
    let r=getRev(); r[currentIndex]=true; setRev(r);
    updatePalette();
}

/* ================= PALETTE ================= */
function renderPalette(){
    let html='';
    for(let i=0;i<TOTAL;i++){
        html+=`<div class="q-box" id="qbox-${i}" onclick="jumpQ(${i})">${i+1}</div>`;
    }
    $('#palette').html(html);
    updatePalette();
}
function updatePalette(){

    let a = getAns();
    let r = getRev();

    for(let i=0;i<TOTAL;i++){

        let qid = QUESTIONS[i].id;
        let b = $('#qbox-'+i);

        b.removeClass('active attempted review not-attempted');

        if(i === currentIndex){
            b.addClass('active');
        }
        else if(a[qid]){
            b.addClass('attempted');
        }
        else if(r[qid]){
            b.addClass('review');
        }
        else{
            b.addClass('not-attempted');
        }
    }
}




function calculateStats(){

    let answers = getAns();
    let total = TOTAL;
    let attempted = 0;
    let correct = 0;
    let wrong = 0;
    let unattempted = 0;

    QUESTIONS.forEach(q => {

        let qid = q.id;

        if(answers[qid] !== undefined){

            attempted++;

            // ✅ TEXT vs TEXT comparison
            if(q.answer && answers[qid].trim() === q.answer.trim()){
                correct++;
            }else{
                wrong++;
            }

        }else{
            unattempted++;
        }
    });

    let accuracy = attempted ? ((correct/attempted)*100).toFixed(2) : 0;
    let percentage = ((correct/total)*100).toFixed(2);

    let performance = 'Poor';
    if(percentage >= 90) performance = 'Excellent';
    else if(percentage >= 75) performance = 'Very Good';
    else if(percentage >= 60) performance = 'Good';
    else if(percentage >= 40) performance = 'Average';

    return {
        total, attempted, correct, wrong, unattempted,
        accuracy, percentage, performance
    };
}


/* ================= SUBMIT ================= */
function submitConfirm(){
    Swal.fire({
        title:'Submit Exam?',
        text:'Once submitted, answers cannot be changed',
        icon:'warning',
        showCancelButton:true
    }).then(r=>{
        if(r.isConfirmed) autoSubmit();
    });
}
function autoSubmit(){

    let answers = getAns();
    let review  = getRev();
    let stats   = calculateStats();

    $.ajax({
        url: "{{ route('exam.submit') }}",   // Laravel route
        method: "POST",
        data: {
            _token: "{{ csrf_token() }}",

            course_id: "{{ $course->id }}",

            answers: answers,          // index based answers
            review: review,            // marked for review
            stats: stats               // scoreboard data
        },
        success: function(res){ 
            Swal.fire({
                icon: 'success',
                title: 'Exam Submitted',
                text: 'Your exam has been submitted successfully'
            }).then(()=>{
                localStorage.clear();

                // 👉 result page redirect (agar hai)
                if (res.attempt_id) {
                    window.location.href = "{{ url('/exam/result') }}/" + res.attempt_id;
                }
            });
        },
        error: function(){
            Swal.fire('Error','Something went wrong','error');
        }
    });
}







</script>

</body>
</html>
