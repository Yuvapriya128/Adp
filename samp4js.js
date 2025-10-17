const quizData = [
  {
    questionImage: 'M1.jpg',
    options: ['10:10','10:02','10:05','02:50'],
    correctOptions: [0] 
  },
  {
    questionImage: 'M2.jpg',
    options: ['03:10','03:00','02:55','30:12'],
    correctOptions: [1] 
  },
  {
    questionImage: 'M4.jpg',
    options: ['12:30','12:29','01:40','01:30'],
    correctOptions: [1] 
  },
  {
    questionImage: 'M3.jpg',
    options: ['03:10','03:00','02:55','30:12'],
    correctOptions: [1]   },
  {
    questionImage: 'M5.jpg',
    options: ['12:00','12:60','11:59','11:00'],
    correctOptions: [0] 
  },
  {
    questionImage: 'M6.jpg',
    options: ['02:30','02:50','01:50','01:10'],
    correctOptions: [3] 
  },
  {
    questionImage: 'M7.jpg',
    options: ['05:30','06:30','05:06','06:06'],
    correctOptions: [0] 
  },
  {
    questionImage: 'M8.jpg',
    options: ['09:00','09:09','09:59','08:59'],
    correctOptions: [0] 
  },
  {
    questionImage: 'M9.jpg',
    options: ['04:45','04:46','05:00','05:12'],
    correctOptions: [2] 
  },
  {
    questionImage: 'M10.jpg',
    options: ['07:10','06:50','07:50','06:10'],
    correctOptions: [1] 
  },

 
];

let currentQuestion = 0;
const totalQuestions = quizData.length;
let score = 0;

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

function clearOptions() {
  const checkboxes = document.querySelectorAll('input[type="checkbox"]');
  checkboxes.forEach(checkbox => {
    checkbox.checked = false;
  });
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
