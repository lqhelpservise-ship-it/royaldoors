<!DOCTYPE html>
<html lang="ru">
<head>
	<script src="/images/t8903001/js/jquery-3.4.1.min.js"></script>

	<style>
		/*AVM:: АНИМИРОВАННАЯ ИКОНКА ИЗБРАННОГО:: НАЧАЛО*/
		.avm-favorite-btn--container{
			border: solid 1px black;
			padding: 25px;
			width: max-content;
			background: lightgray;
		}
		.avm-favorite-btn--container .avm-wrapper{
			position: relative;
			background: white;
			cursor: pointer;
			overflow: hidden;
			z-index: 1;

			width: 63px;
			height: 55px;
		}
		.avm-favorite-btn--container .avm-wrapper:after{
			content: "";
			display: block;
			position: absolute;
			left: 0;
			bottom: 0;
			right: 0;
			top: 100%;
			width: 100%;
			height: 100%;
			z-index: -1;
			background-color: red;
			-webkit-transition: all .5s ease-out;
			-moz-transition: all .5s ease-out;
			-o-transition: all .5s ease-out;
			transition: all .5s ease-out;
		}
		.avm-favorite-btn--container .avm-wrapper:hover::after{
			top: 0;
		}
		.avm-favorite-btn--container .avm-image{
			width: 100%;
		}
		/*AVM:: АНИМИРОВАННАЯ ИКОНКА ИЗБРАННОГО:: ОКОНЧАНИЕ*/
	</style>
</head>

<body>
	<div class="avm-favorite-btn--container">
		<div class="avm-wrapper">
			<img class="avm-image" src="/__site/royaldoors.shop/images/favorite_icon.png" alt="избранное"/>
		</div>
	</div>
</body>
</html>

