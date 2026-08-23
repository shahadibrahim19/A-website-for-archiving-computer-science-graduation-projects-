<!DOCTYPE html>
<html>
<head>
	 <meta charset="UTF-8">
	 <meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>About Us</title>
	<style>
        body {
            background-color: #f0f0f0;
}

header {
	text-align: center;
	margin-top: 50px;
    color: #1a5257;
	font-weight: 600;
}

.team {
	display: flex;
	flex-wrap: wrap;
	justify-content: space-around;
	margin-top: 50px;
}

.member {
	width: 300px;
	margin: 20px;
	padding: 20px;
	background-color: #fff;
	border-radius: 5px;
	box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.2);
	text-align: center;
	transition: 0.7s ease;
}
.member:hover{
	transform: scale(1.1);
}

img {
	width: 150px;
	height: 150px;
	border-radius: 50%;
	object-fit: cover;
	margin-bottom: 20px;
}

h2 {
	font-size: 24px;
	margin-bottom: 10px;
	color: #1a5257 ;
}

p {
	font-size: 16px;
	line-height: 1.5;
	margin-bottom: 20px;
}
    </style>
</head>
<body>
	<header>
		<h1>About Us</h1>
        <p>We are students from Umm Al-Qura University, College of Computer Science in Jumum. We have created a website for archiving graduation projects for the Computer Science department's graduation project course. We aim to develop and enhance it to present it in the best possible way.</p>
	</header>
	<section class="team">
		    <div class="member">
			<img src="imges/home1.jpg" alt="Member 3">
			<h2>shahad </h2>
			<p>CS</p>
			<p>I am a computer science student with a passion for programming and web development. My goal is to create a professional website to showcase and promote talents.</p>
		</div>

        <div class="member">
			<img src="imges/backgraond.png" alt="Member 3">
			<h2>Shuaa </h2>
			<p>CS</p>
			<p>Computer science is one of the important and necessary sciences that stimulates the mind and thinking and is able to keep pace with the times and rapid development in various general magazines. It is very important in all fields of life and is the new language of the age.</p>
		</div>
	
		<div class="member">
			<img src="imges/home2.png" alt="Member 2">
			<h2>Maha </h2>
			<p>CS</p>
			<p>I am a student in the field of computer science, and I have a great passion for web development. I am interested in learning and enhancing my skills in designing and developing websites and web applications.</p>
		</div>
		<div class="member">
			<img src="imges/home.jpeg" alt="Member 3">
			<h2>Wed </h2>
			<p>CS</p>
			<p> I am computer science student,I am knowledgeable and passionate about networks and cybersecurity, and I aspire to strive in this field and delve deeper into it to reach the best. I am good at working on creating and designing web interfaces</p>
		</div>
       	<div class="member">
			<img src="imges/home2.jpg" alt="Member 1">
			<h2>Khulud </h2>
			<p>CS</p>
			<p>My name is Khulud Al-Shanbri, I am a computer science student specializing in web development and user interface design. I am passionate about creating websites and strive to achieve the best results.</p>
		</div>
	</section>
</body>
</html>