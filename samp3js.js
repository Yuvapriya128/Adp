const quizData = [
  {
    questionImage: 'chef.jpg',
    options: ['driver','chef','lawyer','Police'],
    correctOptions: [1] 
  },
  {
    questionImage: 'army.jpg',
    options: ['Army','Doctor','Painter','Dancer'],
    correctOptions: [0] 
  },
  {
    questionImage: 'doctor.jpg',
    options: ['Teacher','Dancer','Doctor','Police'],
    correctOptions: [2] 
  },
  {
    questionImage: 'driver.jpg',
    options: ['Student','Teacher','Painter','Driver'],
    correctOptions: [3] 
  },
  {
    questionImage: 'lawyer.jpg',
    options: ['Driver','Lawyer','Police','Army'],
    correctOptions: [1] 
  },
  {
    questionImage: 'painter.jpg',
    options: ['Lawyer','Doctor','Dancer','Painter'],
    correctOptions: [3] 
  },
  {
    questionImage: 'police.jpg',
    options: ['Police','Lawyer','Doctor','Army'],
    correctOptions: [0] 
  },
  {
    questionImage: 'scientist.jpg',
    options: ['Scientist','Army','Police','Teacher'],
    correctOptions: [0] 
  },
  {
    questionImage: 'surgeon.jpg',
    options: ['Painter','Army','Surgeon','Police'],
    correctOptions: [2] 
  },
  {
    questionImage: 'teacher.jpg',
    options: ['Scientist','Teacher','Police','Surgeon'],
    correctOptions: [1] 
  },

 
];

let currentQuestion = 0;
const totalQuestions = quizData.length;
let score = 0;


function clearOptions() {
  const checkboxes = document.querySelectorAll('input[type="checkbox"]');
  checkboxes.forEach(checkbox => {
    checkbox.checked = false;
  });
}
function loadQuestion() {
  const questionImage = document.getElementById('question-image');
  questionImage.src = quizData[currentQuestion].questionImage;

  const optionLabels = document.querySelectorAll('.option-text');
  for (let i = 0; i < optionLabels.length; i++) {
    optionLabels[i].textContent = quizData[currentQuestion].options[i];
  }
}

function checkAnswer() {
  const selectedOptions = document.querySelectorAll('input[name="option"]:checked');
  let selectedOptionIndexes = [];
  selectedOptions.forEach(option => {
    selectedOptionIndexes.push(parseInt(option.value));
  });

  const correctOptions = quizData[currentQuestion].correctOptions;
  const isCorrect = selectedOptionIndexes.length === correctOptions.length &&
    selectedOptionIndexes.every(index => correctOptions.includes(index));

  if (isCorrect) {
    score++;
  }

  currentQuestion++;
  if (currentQuestion < totalQuestions) {
    loadQuestion();
    clearOptions();
  } else {
    showResult();
  }
}


function showResult() {
  const quizContainer = document.querySelector('.quiz-container');
  quizContainer.innerHTML = `<h2>Quiz completed!</h2>
                              <p>Your score: ${score} out of ${totalQuestions}</p>`;
}

// Start the quiz when the page loads
window.addEventListener('load', () => {
  loadQuestion();
});
