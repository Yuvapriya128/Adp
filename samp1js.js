const quizData = [
  {
    questionImage: 'black.jpg',
    options: ['Black soil', 'Red Soil', 'Sand', 'Silt'],
    correctOptions: [0] 
  },
{
    questionImage: 'humus.jpg',
    options: ['Humus', 'Red soil', 'Black soil', 'Loamy soil'],
    correctOptions: [0] 
  },
  {
    questionImage: 'sand.jpg',
    options: ['Black soil', 'Red Soil', 'Sand', 'Silt'],
    correctOptions: [2] 
  },
{
    questionImage: 'loamy.jpg',
    options: ['loamy', 'clay', 'black soil', 'silt'],
    correctOptions: [0] 
  },
  {
    questionImage: 'silt.jpg',
    options: ['Black soil', 'Red Soil', 'Sand', 'Silt'],
    correctOptions: [3] 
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
