import 'dart:math';

import 'package:flutter/material.dart';
import 'package:upgraded_quizapp/screens/questions.dart';

class Screen extends StatefulWidget {
  const Screen({super.key});

  @override
  State<Screen> createState() => _ScreenState();
}

class _ScreenState extends State<Screen> {
  late List<Map<String, Object>> randomQuestions;
  int questionIndex = 0;
  int score = 0;
  bool isFinished =false;

  void initState(){
    super.initState();
    generateQuestion();
  }

  void generateQuestion(){
    final random = Random();
    final allQuestion = List<Map<String, Object>>.from(QuestionsList);
    allQuestion.shuffle(random);
    randomQuestions = allQuestion.take(10).toList();
  }

void checkAnswer(String selectedAnswer){
  final correctedAnswer = randomQuestions[questionIndex]['answer'] as String;

  if (selectedAnswer == correctedAnswer){
    score++;

  }
  setState(() {
    questionIndex++;
    if(questionIndex>= randomQuestions.length){
      isFinished = true;
    }
  });
}

void restartQuiz(){
  setState(() {
    score = 0;
    questionIndex = 0;
    isFinished = false;
    generateQuestion();
  });
}

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: Text('Home', style: TextStyle(fontSize: 22,),),
      automaticallyImplyLeading: false,
      leading: IconButton(onPressed: () => Navigator.pop(context), icon: Icon(Icons.arrow_back)),
      ),
    body: SafeArea(child: 
    Padding(padding: EdgeInsets.symmetric(horizontal: 20, vertical: 50),
    child: isFinished ? buildScore() : buildQuestion(),
    )
    ),
    );
  }



Widget buildQuestion(){
  final currentQuestion = randomQuestions[questionIndex];
  final questionText = currentQuestion['question'] as String;
  final choices = currentQuestion['choices'] as List<String>;
  
  return Column(
  children: [
    Text('Question ${questionIndex + 1} of ${randomQuestions.length}', style: TextStyle(fontSize: 18, fontWeight: FontWeight.w400),),
    SizedBox(height: 20,),
    Text(questionText, style: TextStyle(fontSize: 24, fontWeight: FontWeight.w400),),
    SizedBox(height: 40,),
    ...choices.map(
      (choice) => Padding(
        padding: 
    EdgeInsets.symmetric(vertical: 8),
    child: ElevatedButton(
      style:  ElevatedButton.styleFrom(
        padding: const EdgeInsets.symmetric(vertical: 20),
        minimumSize: const Size(double.infinity, 60),       
        shape: RoundedRectangleBorder(                      
          borderRadius: BorderRadius.circular(10),
        ),
      ),
                onPressed: () => checkAnswer(choice), child: Text(choice, style: TextStyle(fontSize: 18)),
    ),
    ),
    ),

  ],
);
}

Widget buildScore(){
 String resultMessage;
  if (score <= 5) {
    resultMessage = 'You Failed';
  } else if (score <= 9) {
    resultMessage = "That's Good";
  } else {
    resultMessage = 'Perfect';
  }
    return Center(
      child: Column(
        mainAxisAlignment: MainAxisAlignment.center,
        children: [
          Text(
            'Quiz Finished!',
          
            style: TextStyle(fontSize: 28, fontWeight: FontWeight.bold),
          ),
          SizedBox(height: 20),
          
          SizedBox(height: 20),
          Text(
            
            'Your Score:',
            style: TextStyle(fontSize: 22),
          ),
          Text(
            '$score / ${randomQuestions.length}',
            style:  TextStyle(fontSize: 38, fontWeight: FontWeight.bold),
          ),
          Text(
            resultMessage,
          
            style: TextStyle(fontSize: 28, fontWeight: FontWeight.bold),
          ),
           SizedBox(height: 40),
          ElevatedButton(
            onPressed: restartQuiz,
            style: ElevatedButton.styleFrom(
              padding:  EdgeInsets.symmetric(horizontal: 40, vertical: 16),
            ),
            child:  Text('Restart Quiz', style: TextStyle(fontSize: 20)),
          ),
        ],
      ),
    );
}

}