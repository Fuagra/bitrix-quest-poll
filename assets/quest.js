/**
 * Минимальная JS-обвязка экрана прохождения квеста.
 *
 * Переходы между шагами идут обычными POST-формами компонента
 * (class.php обрабатывает BEGIN_POLL / START_FIRST_QUESTION / TAB /
 * ANSWER_SUBMIT / SKIP_QUESTION / USE_HINT / NEXT_STEP), поэтому прогресс
 * хранится на сервере и прохождение можно продолжить с любого устройства.
 * JS отвечает только за удобство ввода.
 */
$(function () {
	// Кнопка "Проверить" активна только когда введён ответ
	$('body').on('input change', '.question_item_input input', function () {
		var $question = $(this).closest('.question_item');
		var hasValue = !!$(this).val();
		$question.find('.question_item_btn .question_submit').each(function () {
			$(this).prop('disabled', !hasValue);
		});
	});
});
