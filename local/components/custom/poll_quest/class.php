<?php
use Bitrix\Main\Loader;

class PollQuest extends CBitrixComponent
{
	public function executeComponent()
	{
		if (!Loader::includeModule('iblock')) {
			$this->arResult['ERROR'] = "Y";
			return;
		}

		$this->arParams['CACHE_TYPE'] = 'N';

		$this->arParams['POLLS_IBLOCK_ID'] = (int)$this->arParams['POLLS_IBLOCK_ID'];
		$this->arParams['QUESTIONS_IBLOCK_ID'] = (int)$this->arParams['QUESTIONS_IBLOCK_ID'];
		$this->arParams['TOKEN_PARAM'] = $this->arParams['TOKEN_PARAM'] ?? 'TOKEN';

		$tokenRaw = $this->arParams['VARIABLES']['ELEMENT_CODE'] ?? $_GET[$this->arParams['TOKEN_PARAM']] ?? 'CODE';
		$token = trim(explode('?', explode('/', $tokenRaw)[0])[0]);

		if (!$token) {
			$this->arResult['ERROR'] = "Y";
			$this->includeComponentTemplate();
			return;
		}

		$pollRes = CIBlockElement::GetList([], [
			'IBLOCK_ID' => $this->arParams['POLLS_IBLOCK_ID'],
			'=CODE' => $token,
			'ACTIVE' => 'Y'
		], false, false, ['ID', 'IBLOCK_ID', 'NAME', 'DETAIL_TEXT', 'PROPERTY_*']);

		if (!($pollEl = $pollRes->GetNextElement())) {
			$this->arResult['ERROR'] = "Y";
			$this->includeComponentTemplate();
			return;
		}

		$fields = $pollEl->GetFields();
		$props = $pollEl->GetProperties();

		$this->arResult['POLL'] = array_merge($fields, $props);
		$this->arResult['TOKEN'] = $token;
		$this->arResult['QUESTION_IDS'] = array_map('intval', (array)$props['QUESTIONS']['VALUE']);
		$this->arResult['ACTIVE_QUESTION'] = $props['ACTIVE_QUESTION']['VALUE'];
		$this->arResult['QUESTION_TOTAL'] = count($this->arResult['QUESTION_IDS']);
		$this->arResult['QUESTION_NUMBER'] = 1;

		if (is_numeric($this->arResult['ACTIVE_QUESTION'])) {
			$index = array_search((int)$this->arResult['ACTIVE_QUESTION'], $this->arResult['QUESTION_IDS']);
			if ($index !== false) {
				$this->arResult['QUESTION_NUMBER'] = $index + 1;
			}
		}

		$rawAnswers = $props['ANSWERS_JSON']['~VALUE'] ?? '';
		if (is_array($rawAnswers)) {
			$rawAnswers = $rawAnswers['TEXT'] ?? '';
		}
		$this->arResult['ANSWERS'] = json_decode((string)$rawAnswers ?: '[]', true) ?: [];

		// Обработка POST-формы (важно сделать перед загрузкой вопроса и ответов)
		if ($_POST['BEGIN_POLL']) {
			CIBlockElement::SetPropertyValuesEx($fields['ID'], $fields['IBLOCK_ID'], [
				'ACTIVE_QUESTION' => 'start'
			]);
			LocalRedirect($this->arParams['SEF_FOLDER'] . $token . '/');
		} elseif ($_POST['START_FIRST_QUESTION']) {
			$first = reset($this->arResult['QUESTION_IDS']);
			CIBlockElement::SetPropertyValuesEx($fields['ID'], $fields['IBLOCK_ID'], [
				'ACTIVE_QUESTION' => $first
			]);
			$this->startAnswer($first);
			LocalRedirect($this->arParams['SEF_FOLDER'] . $token . '/');
		} elseif ($_POST['TAB']) {
			$this->tabAnswer();
			LocalRedirect($this->arParams['SEF_FOLDER'] . $token . '/');
		} elseif ($_POST['ANSWER_SUBMIT']) {
			$this->handleAnswer();
		} elseif (isset($_POST['SKIP_QUESTION'])) {
			$this->skipQuestion();
		} elseif ($_POST['NEXT_STEP']) {
			$this->goToNextQuestion();
		} elseif (isset($_POST['USE_HINT'])) {
			$this->handleHint();
		}

		// После обработки POST загружаем текущий вопрос и результаты по нему
		if (is_numeric($this->arResult['ACTIVE_QUESTION'])) {
			$qid = (int)$this->arResult['ACTIVE_QUESTION'];
			$qRes = CIBlockElement::GetList([], [
				'IBLOCK_ID' => $this->arParams['QUESTIONS_IBLOCK_ID'],
				'ID' => $qid
			], false, false, [
				'IBLOCK_ID', 'ID', 'NAME', 'DETAIL_TEXT',
				'PROPERTY_HINT_1', 'PROPERTY_HINT_2', 'PROPERTY_HINT_3',
				'PROPERTY_INTRO_TEXT', 'PROPERTY_LOCATION_TITLE', 'PROPERTY_LOCATION_TEXT', 'PROPERTY_LOCATION_IMAGE',
				'PROPERTY_COMPLETE_IMAGE', 'PROPERTY_COMPLETE_TEXT', 'PROPERTY_COMPLETE_BTN', 'PROPERTY_COMPLETE_BTN_LINK',
				'PROPERTY_CORRECT_ANSWER', 'PROPERTY_END_QUESTION', 'PREVIEW_TEXT', 'PREVIEW_PICTURE'
			]);
			if ($q = $qRes->Fetch()) {
				$q['HELP'] = array();
				$dbHelp = CIBlockElement::GetProperty($q['IBLOCK_ID'], $q['ID'], "sort", "asc", array("CODE" => "HELP"));
				while($arHelp = $dbHelp->GetNext()){
					$q['HELP'][] = $arHelp;
				}
			    if($q['PROPERTY_LOCATION_IMAGE_VALUE']){
			        $q['PROPERTY_LOCATION_IMAGE_VALUE'] = CFile::GetFileArray($q['PROPERTY_LOCATION_IMAGE_VALUE']);
			    }
			    if($q['PROPERTY_COMPLETE_IMAGE_VALUE']){
			        $q['PROPERTY_COMPLETE_IMAGE_VALUE'] = CFile::GetFileArray($q['PROPERTY_COMPLETE_IMAGE_VALUE']);
			    }
				$this->arResult['QUESTION'] = $q;

				$answerResult = null;
				foreach ($this->arResult['ANSWERS'] as $a) {
					if ((int)$a['question_id'] === $qid) {
						$answerResult = $a;
						break;
					}
				}
				$this->arResult['ANSWER_RESULT'] = $answerResult;

				if ($answerResult !== null) {
					$this->arResult['CORRECT_EXPLANATION'] = $q['PREVIEW_TEXT'];
					$this->arResult['CORRECT_EXPLANATION_IMAGE'] = $q['PREVIEW_PICTURE']
						? CFile::GetFileArray($q['PREVIEW_PICTURE'])
						: false;
				}
			}
		}

		$this->arResult['SHOW_INTRO'] = false;
		$this->arResult['SHOW_START'] = false;
		$this->arResult['SHOW_QUESTION'] = false;
		$this->arResult['SHOW_FINISH'] = false;

		if (!$this->arResult['ACTIVE_QUESTION']) {
			$this->arResult['SHOW_INTRO'] = true;
		} elseif ($this->arResult['ACTIVE_QUESTION'] === 'start') {
			$this->arResult['SHOW_START'] = true;
		} elseif ($this->arResult['ACTIVE_QUESTION'] === 'success') {
			$this->arResult['SHOW_FINISH'] = true;
		} elseif (is_numeric($this->arResult['ACTIVE_QUESTION'])) {
			$this->arResult['SHOW_QUESTION'] = true;
		}

		$this->includeComponentTemplate();
	}
	private function getHintCount(array $question): int
	{
		$count = 0;
		foreach (['HINT_1', 'HINT_2', 'HINT_3'] as $field) {
			if (!empty($question[$field]['VALUE'])) {
				$count++;
			}
		}
		return $count;
	}
	private function startAnswer($qid)
	{
		$failCount = (int)($_POST['FAIL_COUNT'] ?? 0);

		$qRes = CIBlockElement::GetList([], [
			'IBLOCK_ID' => $this->arParams['QUESTIONS_IBLOCK_ID'],
			'ID' => $qid
		]);
		if (!($el = $qRes->GetNextElement())) return;

		$fields = $el->GetFields();
		$props = $el->GetProperties();

		$hintCount = $this->getHintCount($props);
		$existingHints = array_fill(0, $hintCount, false);
		$questionStarted = false;
		foreach ($this->arResult['ANSWERS'] as $a) {
			if ((int)$a['question_id'] === $qid) {
				if($a['hints']){
					$existingHints = $a['hints'];
				} else {
					$existingHints = array_fill(0, $hintCount, false);
				}
				$questionStarted = !empty($a['question_started']);
				break;
			}
		}

		$entry = [
			'question_id' => $qid,
			'answer' => '',
			'hints' => $existingHints,
			'fail_count' => $failCount,
			'is_correct' => false,
			'skipped' => false,
			'question_started' => $questionStarted,
			'tab' => 'location'
		];

		$answers = array_filter($this->arResult['ANSWERS'], fn($e) => (int)$e['question_id'] !== $qid);
		$answers[] = $entry;
		$this->arResult['ANSWERS'] = $answers;

		CIBlockElement::SetPropertyValuesEx(
			$this->arResult['POLL']['ID'],
			$this->arParams['POLLS_IBLOCK_ID'],
			['ANSWERS_JSON' => json_encode($answers, JSON_UNESCAPED_UNICODE)]
		);

		$this->arResult['ANSWER_RESULT'] = $entry;
		$this->arResult['CORRECT_EXPLANATION'] = $fields['PREVIEW_TEXT'];
		$this->arResult['CORRECT_EXPLANATION_IMAGE'] = $fields['PREVIEW_PICTURE'] > 0
			? CFile::GetFileArray($fields['PREVIEW_PICTURE'])
			: false;
	}

	private function tabAnswer()
	{
		$qid = (int)$this->arResult['ACTIVE_QUESTION'];
		$tab = $_POST['TAB'];
		$last_tab = false;
		if($_POST['LAST_TAB']){
			$last_tab = $_POST['LAST_TAB'];
		}
		$failCount = (int)($_POST['FAIL_COUNT'] ?? 0);

		$qRes = CIBlockElement::GetList([], [
			'IBLOCK_ID' => $this->arParams['QUESTIONS_IBLOCK_ID'],
			'ID' => $qid
		]);
		if (!($el = $qRes->GetNextElement())) return;

		$fields = $el->GetFields();
		$props = $el->GetProperties();

		$hintCount = $this->getHintCount($props);
		$existingHints = array_fill(0, $hintCount, false);
		$answer = '';
		$isCorrect = false;
		$skipped = false;
		$questionStarted = false;
		foreach ($this->arResult['ANSWERS'] as $a) {
			if ((int)$a['question_id'] === $qid) {
				if($a['hints']){
					$existingHints = $a['hints'];
				} else {
					$existingHints = array_fill(0, $hintCount, false);
				}
				$answer = $a['answer'] ?? '';
				$isCorrect = $a['is_correct'] ?? false;
				$skipped = $a['skipped'] ?? false;
				$questionStarted = !empty($a['question_started']);
				break;
			}
		}

		// Кнопка "Итак, вопрос!" нажата - запоминаем это для текущего вопроса
		if (!empty($_POST['START_QUESTION'])) {
			$questionStarted = true;
		}

		$entry = [
			'question_id' => $qid,
			'answer' => $answer,
			'hints' => $existingHints,
			'fail_count' => $failCount,
			'is_correct' => $isCorrect,
			'skipped' => $skipped,
			'question_started' => $questionStarted,
			'tab' => $tab,
			'last_tab' => $last_tab
		];

		$answers = array_filter($this->arResult['ANSWERS'], fn($e) => (int)$e['question_id'] !== $qid);
		$answers[] = $entry;
		$this->arResult['ANSWERS'] = $answers;

		CIBlockElement::SetPropertyValuesEx(
			$this->arResult['POLL']['ID'],
			$this->arParams['POLLS_IBLOCK_ID'],
			['ANSWERS_JSON' => json_encode($answers, JSON_UNESCAPED_UNICODE)]
		);

		$this->arResult['ANSWER_RESULT'] = $entry;
		$this->arResult['CORRECT_EXPLANATION'] = $fields['PREVIEW_TEXT'];
		$this->arResult['CORRECT_EXPLANATION_IMAGE'] = $fields['PREVIEW_PICTURE'] > 0
			? CFile::GetFileArray($fields['PREVIEW_PICTURE'])
			: false;
	}

	private function handleAnswer()
	{
		$qid = (int)$this->arResult['ACTIVE_QUESTION'];
		$answer = trim($_POST['ANSWER']);
		$failCount = (int)($_POST['FAIL_COUNT'] ?? 0);

		$qRes = CIBlockElement::GetList([], [
			'IBLOCK_ID' => $this->arParams['QUESTIONS_IBLOCK_ID'],
			'ID' => $qid
		]);
		if (!($el = $qRes->GetNextElement())) return;

		$fields = $el->GetFields();
		$props = $el->GetProperties();

		$correctRaw = $props['CORRECT_ANSWER']['VALUE'];
		$correctAnswers = is_array($correctRaw) ? $correctRaw : [$correctRaw];
		$correctAnswers = array_map('mb_strtolower', array_map('trim', $correctAnswers));

		$isCorrect = in_array(mb_strtolower($answer), $correctAnswers);

		$hintCount = $this->getHintCount($props);
		$existingHints = array_fill(0, $hintCount, false);
		$tab = 'question';
		$questionStarted = false;
		foreach ($this->arResult['ANSWERS'] as $a) {
			if ((int)$a['question_id'] === $qid) {
				if($a['hints']){
					$existingHints = $a['hints'];
				} else {
					$existingHints = array_fill(0, $hintCount, false);
				}
				$tab = $a['tab'] ?? 'question';
				$questionStarted = !empty($a['question_started']);
				break;
			}
		}

		$entry = [
			'question_id' => $qid,
			'answer' => $answer,
			'hints' => $existingHints,
			'fail_count' => $failCount,
			'is_correct' => $isCorrect,
			'skipped' => false,
			'question_started' => $questionStarted,
			'tab' => $tab
		];

		$answers = array_filter($this->arResult['ANSWERS'], fn($e) => (int)$e['question_id'] !== $qid);
		$answers[] = $entry;
		$this->arResult['ANSWERS'] = $answers;

		CIBlockElement::SetPropertyValuesEx(
			$this->arResult['POLL']['ID'],
			$this->arParams['POLLS_IBLOCK_ID'],
			['ANSWERS_JSON' => json_encode($answers, JSON_UNESCAPED_UNICODE)]
		);

		$this->arResult['ANSWER_RESULT'] = $entry;
		$this->arResult['CORRECT_EXPLANATION'] = $fields['PREVIEW_TEXT'];
		$this->arResult['CORRECT_EXPLANATION_IMAGE'] = $fields['PREVIEW_PICTURE'] > 0
			? CFile::GetFileArray($fields['PREVIEW_PICTURE'])
			: false;
	}

	private function skipQuestion()
	{
		$qid = (int)$this->arResult['ACTIVE_QUESTION'];
		if (!$qid) return;

		// Получаем текущий вопрос
		$res = CIBlockElement::GetList([], [
			'IBLOCK_ID' => $this->arParams['QUESTIONS_IBLOCK_ID'],
			'ID' => $qid
		]);
		if (!($el = $res->GetNextElement())) return;

		$fields = $el->GetFields();
		$props = $el->GetProperties();

		// Получаем уже существующие ответы и подсказки
		$hintCount = $this->getHintCount($props);
		$existingHints = array_fill(0, $hintCount, false);
		$questionStarted = false;
		foreach ($this->arResult['ANSWERS'] as $a) {
			if ((int)$a['question_id'] === $qid) {
				if($a['hints']){
					$existingHints = $a['hints'];
				} else {
					$existingHints = array_fill(0, $hintCount, false);
				}
				$questionStarted = !empty($a['question_started']);
				break;
			}
		}

		$entry = [
			'question_id' => $qid,
			'answer' => '',
			'hints' => $existingHints,
			'fail_count' => 0,
			'is_correct' => false,
			'skipped' => true,
			'question_started' => $questionStarted,
			'tab' => 'question'
		];

		$answers = array_filter($this->arResult['ANSWERS'], fn($e) => (int)$e['question_id'] !== $qid);
		$answers[] = $entry;
		$this->arResult['ANSWERS'] = $answers;

		CIBlockElement::SetPropertyValuesEx(
			$this->arResult['POLL']['ID'],
			$this->arParams['POLLS_IBLOCK_ID'],
			['ANSWERS_JSON' => json_encode($answers, JSON_UNESCAPED_UNICODE)]
		);

		$this->arResult['ANSWER_RESULT'] = $entry;
		$this->arResult['CORRECT_EXPLANATION'] = $fields['PREVIEW_TEXT'];
		$this->arResult['CORRECT_EXPLANATION_IMAGE'] = $fields['PREVIEW_PICTURE'] > 0
			? CFile::GetPath($fields['PREVIEW_PICTURE'])
			: false;
	}

	private function goToNextQuestion()
	{
		$currQid = $this->arResult['ACTIVE_QUESTION'];
		$all = $this->arResult['QUESTION_IDS'];

		if ($currQid === 'start') {
			$next = reset($all);
		} elseif ($currQid === 'success') {
			$next = false;
		} else {
			$index = array_search((int)$currQid, $all);
			if ($index === false || $index === count($all) - 1) {
				$next = 'success';
			} else {
				$next = $all[$index + 1];
			}
		}

		CIBlockElement::SetPropertyValuesEx(
			$this->arResult['POLL']['ID'],
			$this->arParams['POLLS_IBLOCK_ID'],
			['ACTIVE_QUESTION' => $next]
		);
		$this->startAnswer($next);
		LocalRedirect($this->arParams['SEF_FOLDER'] . $this->arResult['TOKEN'] . '/');
	}

	private function handleHint()
	{
		$qid = (int)$this->arResult['ACTIVE_QUESTION'];
		if (!$qid) return;

		$res = CIBlockElement::GetList([], [
			'IBLOCK_ID' => $this->arParams['QUESTIONS_IBLOCK_ID'],
			'ID' => $qid
		]);
		if (!($el = $res->GetNextElement())) return;

		$fields = $el->GetFields();
		$props = $el->GetProperties();

		// Проверяем есть ли в POST ключ USE_HINT и преобразуем к int (индекс подсказки)
		if (!isset($_POST['USE_HINT'])) return;
		$hintIndex = (int)$_POST['USE_HINT'] - 1; // из UI обычно подсказки нумеруются с 1

		if ($hintIndex < 0 || $hintIndex > 2) return; // индексы подсказок 0,1,2

		$answers = $this->arResult['ANSWERS'];
		$found = false;
		$hintCount = $this->getHintCount($props);
		foreach ($answers as &$answer) {
			if ((int)$answer['question_id'] === $qid) {
				if (!isset($answer['hints']) || !is_array($answer['hints'])) {
					$answer['hints'] = array_fill(0, $hintCount, false);
				} else {
					for ($i = 0; $i < $hintCount; $i++) {
						if (!isset($answer['hints'][$i])) {
							$answer['hints'][$i] = false;
						} else {
							$answer['hints'][$i] = (bool)$answer['hints'][$i];
						}
					}
				}

				$answer['hints'][$hintIndex] = true;
				$found = true;
				break;
			}
		}
		unset($answer);

		if (!$found) {
			$hints = array_fill(0, $hintCount, false);
			$hints[$hintIndex] = true;
			$answers[] = [
				'question_id' => $qid,
				'answer' => '',
				'hints' => $hints,
				'fail_count' => 0,
				'is_correct' => false,
				'skipped' => false,
				'tab' => 'question'
			];
		}

		CIBlockElement::SetPropertyValuesEx(
			$this->arResult['POLL']['ID'],
			$this->arParams['POLLS_IBLOCK_ID'],
			['ANSWERS_JSON' => json_encode($answers, JSON_UNESCAPED_UNICODE)]
		);

		$this->arResult['ANSWERS'] = $answers;
		foreach ($answers as $a) {
			if ((int)$a['question_id'] === $qid) {
				$this->arResult['ANSWER_RESULT'] = $a;
				break;
			}
		}
	}
}
