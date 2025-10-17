const quizData = [
  {
    questionImage: 'chilli.jpg',
    options: ['Stem','Root','Fruit','Flower'],
    correctOptions: [2] 
  },
  {
    questionImage: 'asparagus.jpg',
    options: ['Stem','Root','Leaf','Flower'],
    correctOptions: [0] 
  },
  {
    questionImage: 'beetroot.jpg',
    options: ['Stem','Root','Leaf','Flower'],
    correctOptions: [1] 
  },
  {
    questionImage: 'broccoli.jpg',
    options: ['Stem','Root','Leaf','Flower'],
    correctOptions: [3] 
  },
  {
    questionImage: 'carrot.jpg',
    options: ['Stem','Root','Leaf','Flower'],
    correctOptions: [1] 
  },
  {
    questionImage: 'cauli.jpg',
    options: ['Stem','Root','Leaf','Flower'],
    correctOptions: [3] 
  },
  {
    questionImage: 'ginger.jpg',
    options: ['Stem','Root','Leaf','Flower'],
    correctOptions: [0] 
  },
  {
    questionImage: 'gonion.jpg',
    options: ['Stem','Root','Leaf','Flower'],
    correctOptions: [0] 
  },
  {
    questionImage: 'lettuce.jpg',
    options: ['Stem','Root','Leaf','Flower'],
    correctOptions: [2] 
  },
  {
    questionImage: 'onion.jpg',
    options: ['Stem','Root','Leaf','Flower'],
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
