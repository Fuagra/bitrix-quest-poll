<?if (!defined("B_PROLOG_INCLUDED")||B_PROLOG_INCLUDED!==true)die();

/**
 * result_modifier.php
 * Подтягивает данные квеста (для шапки экрана прохождения) и проверяет,
 * оставлен ли уже отзыв по текущему токену (чтобы не показывать форму повторно).
 *
 * В исходном проекте здесь же была переадресация между языковыми поддоменами
 * (решение dev2fun.multidomain). В этой версии мультиязычность намеренно
 * исключена, чтобы репозиторий не зависел от стороннего решения.
 */

$arResult['POLL']['QUEST']['ARRAY'] = array();
$arResult['REVIEW_QUEST'] = false;

$reviewsIblockId = (int)($arParams['REVIEWS_IBLOCK_ID'] ?? 0);

if (CModule::IncludeModule("iblock")) {
	if ($arResult['POLL']['QUEST']['VALUE']) {
		$dbPoll = CIBlockElement::GetList(
			Array("ID" => "ASC"),
			Array(
				"IBLOCK_ID" => $arResult['POLL']['QUEST']['LINK_IBLOCK_ID'],
				"ID" => $arResult['POLL']['QUEST']['VALUE'],
			),
			false,
			false,
			Array(
				'ID',
				'NAME',
				'DETAIL_TEXT',
				'PREVIEW_PICTURE',
				'PROPERTY_SUBTITLE',
				'PROPERTY_IMAGE_QUEST',
				'PROPERTY_LOCATION_IMAGE',
				'PROPERTY_LOCATION_TITLE',
				'PROPERTY_LOCATION_TEXT',
			)
		);
		while ($arPoll = $dbPoll->GetNext()) {
			$arPoll["PREVIEW_PICTURE"] = CFile::GetPath($arPoll["PREVIEW_PICTURE"]);
			$arPoll["PROPERTY_IMAGE_QUEST_VALUE"] = CFile::GetPath($arPoll["PROPERTY_IMAGE_QUEST_VALUE"]);
			$arPoll["PROPERTY_LOCATION_IMAGE_VALUE"] = CFile::GetFileArray($arPoll["PROPERTY_LOCATION_IMAGE_VALUE"]);
			$arResult['POLL']['QUEST']['ARRAY'] = $arPoll;
		}
	}

	if ($arResult['TOKEN'] && $reviewsIblockId > 0) {
		$dbReview = CIBlockElement::GetList(
			Array("ID" => "ASC"),
			Array(
				"IBLOCK_ID" => $reviewsIblockId,
				"PROPERTY_CODE_QUEST" => $arResult['TOKEN'],
			),
			false,
			false,
			Array('ID')
		);
		while ($arReview = $dbReview->GetNext()) {
			$arResult['REVIEW_QUEST'] = true;
		}
	}
}
