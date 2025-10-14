import 'package:flutter/material.dart';
import 'package:upgraded_quizapp/screens/title.dart';

void main(){
  runApp(Upgraded_QuizApp());
}

class Upgraded_QuizApp extends StatelessWidget {
  const Upgraded_QuizApp({super.key});

  @override
  Widget build(BuildContext context) {
    return MaterialApp(debugShowCheckedModeBanner: false,
      home: TitleScreen(),
    );
  }
}