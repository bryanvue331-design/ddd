<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Quiz Insta Rose</title>
<style>
* { box-sizing: border-box; margin: 0; padding: 0; font-family: Arial, sans-serif; }
body { 
    min-height: 100vh; display: flex; justify-content: center; align-items: center; padding: 1rem; 
    background-image: url('https://images.unsplash.com/photo-1594744803329-e58b31de8bf5?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80');
    background-size: cover; background-position: center; background-attachment: fixed;
    background-blend-mode: overlay; background-color: rgba(255,192,203,0.85);
}
button { cursor: pointer; border: none; }
.fade-in { animation: fadeIn 0.5s ease-out forwards; }
@keyframes fadeIn { from {opacity:0; transform: translateY(20px);} to {opacity:1; transform:translateY(0);} }

/* Quiz card */
.quiz-card { background-color: rgba(255,255,255,0.9); backdrop-filter: blur(5px); border-radius: 24px; overflow: hidden; max-width: 460px; width: 100%; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
.quiz-card:hover { transform: scale(1.01); transition: transform 0.3s; }

/* Header */
.quiz-header { background-color: #db2777; color: white; padding: 1.5rem; text-align:center; position: relative; }
.quiz-header h1 { font-size: 1.5rem; font-weight: bold; }
.quiz-header p { margin-top: 0.25rem; color: #ffe4f0; font-size: 0.9rem; }

/* Progress */
.progress-bar-bg { height: 0.5rem; background: #ffe4f0; width: 100%; }
.progress-bar-fill { height: 100%; background: #db2777; width: 25%; transition: width 0.5s; }

/* Question styles */
.question { padding: 1.5rem; }
.question .step-circle { background: #db2777; color: white; border-radius: 50%; width: 2rem; height:2rem; display: flex; align-items:center; justify-content:center; margin-right:0.5rem; }
.question h2 { font-size: 1.1rem; font-weight: 600; margin-bottom:1rem; display:inline-block; }
.option-btn { width: 100%; padding: 0.75rem; border-radius: 0.5rem; margin-bottom:0.5rem; background:#ffe4f0; color:#db2777; font-weight:500; transition: all 0.2s; display:flex; align-items:center; }
.option-btn:hover { transform: translateY(-3px); box-shadow: 0 10px 20px rgba(0,0,0,0.1); }

/* Footer */
.quiz-footer { background: #ffe4f0; text-align:center; padding:1rem; color:#db2777; font-size:0.8rem; border-top:1px solid #fcd5e5; }

/* Popup */
#popup-overlay { position: fixed; inset:0; background: rgba(0,0,0,0.55); display:none; align-items:center; justify-content:center; z-index:9999; cursor:pointer; }
#popup-box { background: #fff; width: 460px; padding: 2rem; border-radius: 12px; text-align:center; position: relative; cursor:pointer; }
.close-btn { position:absolute; top:0.5rem; right:0.5rem; font-size:28px; background:none; color:#333; cursor:pointer; }
.button-row { display:flex; gap:0.5rem; margin-top:1.5rem; }
.btn { flex:1; padding:0.75rem; border-radius:8px; font-size:1rem; color:white; }
.ok-btn { background:#1f4fd8; }
.reject-btn { background:#777; }

/* Hide popup on mobile */
@media (max-width:1024px) { #popup-overlay { display:none !important; } }

</style>
</head>
<body>

<!-- Popup -->
<div id="popup-overlay" onclick="closeAndRedirect()">
  <div id="popup-box">
    <button class="close-btn">×</button>
    <h2>Bienvenue</h2>
    <p>
      Ce site est destiné aux visiteurs français âgés de 35 ans et plus.<br><br>
      Veuillez confirmer si vous souhaitez continuer.
    </p>
    <div class="button-row">
      <button class="btn ok-btn">OK</button>
      <button class="btn reject-btn">Refuser</button>
    </div>
  </div>
</div>

<!-- Quiz -->
<div class="quiz-card">
  <div class="quiz-header">
    <h1>Quiz Insta Rose</h1>
    <p>Répondez à quelques questions pour continuer</p>
  </div>
  <div class="progress-bar-bg"><div id="progress" class="progress-bar-fill"></div></div>

  <!-- Question 1 -->
  <div class="question fade-in" id="question-1">
    <div style="display:flex;align-items:center;margin-bottom:1rem;">
      <div class="step-circle">1</div>
      <h2>Connaissez-vous Insta Rose 18+ ?</h2>
    </div>
    <button class="option-btn" onclick="answerQuestion(1,'yes')">Oui, je le connais</button>
    <button class="option-btn" onclick="answerQuestion(1,'no')">Non, je ne le connais pas</button>
  </div>

  <!-- Question 2 -->
  <div class="question hidden" id="question-2">
    <div style="display:flex;align-items:center;margin-bottom:1rem;">
      <div class="step-circle">2</div>
      <h2>Voulez-vous voir ce qu'il offre ?</h2>
    </div>
    <button class="option-btn" onclick="answerQuestion(2,'yes')">Oui, montrez-moi !</button>
    <button class="option-btn" onclick="answerQuestion(2,'no')">Non, pas intéressé</button>
  </div>

  <!-- Question 3 Yes Path -->
  <div class="question hidden" id="question-3-yes">
    <div style="display:flex;align-items:center;margin-bottom:1rem;">
      <div class="step-circle">3</div>
      <h2>Excellente décision !</h2>
    </div>
    <p>Vous êtes sur le point de rejoindre une communauté exclusive pleine de plaisir et de surprises.</p>
    <button class="option-btn" onclick="completeQuiz()">Rejoindre Insta Rose 18+</button>
  </div>

  <!-- Question 3 No Path -->
  <div class="question hidden" id="question-3-no">
    <div style="display:flex;align-items:center;margin-bottom:1rem;">
      <div class="step-circle">3</div>
      <h2>Êtes-vous sûr ?</h2>
    </div>
    <button class="option-btn" onclick="answerQuestion(3,'reconsider')">Peut-être que je vais reconsidérer</button>
    <button class="option-btn" onclick="answerQuestion(3,'no')">Non, vraiment pas intéressé</button>
  </div>

  <!-- Final Screen -->
  <div class="question hidden" id="final-screen" style="text-align:center;">
    <p>Merci pour vos réponses !</p>
    <a href="{offer}" class="option-btn">Aller sur CH Dating</a>
  </div>

  <div class="quiz-footer">Réservé aux +18 ans. En continuant, vous acceptez nos conditions d'utilisation.</div>
</div>

<script>
// Popup logic
document.addEventListener('DOMContentLoaded', () => {
  if(window.innerWidth>=1024) document.getElementById('popup-overlay').style.display='flex';
});
function closeAndRedirect(){ window.location.href='https://abc.com'; }

// Quiz logic
let currentQuestion=1; let answers={};
function answerQuestion(q,a){
  answers[`q${q}`]=a;
  document.getElementById(`question-${q}`).classList.add('hidden');
  if(q===1){currentQuestion=2; document.getElementById('question-2').classList.remove('hidden'); document.getElementById('progress').style.width='50%';}
  else if(q===2){
    if(a==='yes'){currentQuestion='3-yes'; document.getElementById('question-3-yes').classList.remove('hidden');}
    else{currentQuestion='3-no'; document.getElementById('question-3-no').classList.remove('hidden');}
    document.getElementById('progress').style.width='75%';
  }
  else if(q===3){
    if(a==='reconsider'){ document.getElementById('question-3-no').classList.add('hidden'); document.getElementById('question-2').classList.remove('hidden'); document.getElementById('progress').style.width='50%'; currentQuestion=2;}
    else showFinalScreen();
  }
}
function completeQuiz(){ showFinalScreen(); }
function showFinalScreen(){ document.querySelectorAll('.question').forEach(q=>q.classList.add('hidden')); document.getElementById('final-screen').classList.remove('hidden'); document.getElementById('progress').style.width='100%'; }
</script>

</body>
</html>
