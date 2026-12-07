<?if (!defined("B_PROLOG_INCLUDED")||B_PROLOG_INCLUDED!==true)die();
require_once __DIR__ . '/QuestIcons.php';
$APPLICATION->SetTitle($arResult['POLL']['QUEST']['ARRAY']['NAME']);
$APPLICATION->SetPageProperty("title", $arResult['POLL']['QUEST']['ARRAY']['NAME']);
?>
<div id="detail_quest">
<?if ($arResult['ACTIVE_QUESTION']=='success'):?>
	<div class="detail_quest">
		<div class="detail_quest_info">
			<div class="detail_quest_final">
				<div class="title">
					<h1 class="mobile_none">Поздравляем!</h1>
				</div>
				<?
				$countRight = 0;
				foreach($arResult['ANSWERS'] as $answer){
					if (is_array($answer) && isset($answer['is_correct']) && $answer['is_correct'] == true) {
						$countRight++;
					}
				};
				?>
				<div class="text">
					<p>Вы успешно завершили квест! Правильных ответов <span><?=$countRight?> из <?=$arResult['QUESTION_TOTAL']?>.</span> Пожалуйста, оставьте отзыв, нам очень важно Ваше мнение, это помогает нам стать лучше. У нас есть еще много интересных квестов, с которыми мы можете ознакомиться в <a href="/quests/">каталоге.</a></p>
					<p><span>До скорых встреч!</span></p>
				</div>
				<?if(!$arResult['REVIEW_QUEST']):?>
					<div class="btn_block">
						<a href="#" class="btn" data-modal="#reviewModal">Оставить отзыв</a>
					</div>
				<?endif;?>
			</div>
		</div>
		<div class="detail_quest_image">
			<div class="title mobile_flex">
				<h1>Поздравляем!</h1>
			</div>
			<?if(is_array($arResult['POLL']['QUEST']['ARRAY']['PROPERTY_LOCATION_IMAGE_VALUE'])):?>
				<div class="image">
					<img src="<?=$arResult['POLL']['QUEST']['ARRAY']['PROPERTY_LOCATION_IMAGE_VALUE']['SRC']?>" alt="">
					<?if($arResult['POLL']['QUEST']['ARRAY']['PROPERTY_LOCATION_IMAGE_VALUE']['DESCRIPTION']):?>
						<div class="image_text"><?=$arResult['POLL']['QUEST']['ARRAY']['PROPERTY_LOCATION_IMAGE_VALUE']['DESCRIPTION']?></div>
					<?endif;?>
				</div>
			<?endif;?>
		</div>
	</div>
	<?if(!$arResult['REVIEW_QUEST']):?>
		<div class="modal" id="reviewModal" tabindex="-1" role="dialog" aria-hidden="true">
			<div class="modal-dialog modal-lg" role="document">
				<div class="modal-content">
					<div class="modal-body">
						<div class="modal-close js-modal-close"></div>
						<?$APPLICATION->IncludeComponent(
							// Форма отзыва: в боевом проекте — платный модуль altasib.feedbackform.
							// Замените на свою форму; отзыв должен сохранять код квеста в CODE_QUEST,
							// чтобы result_modifier.php скрывал кнопку после отправки.
							"altasib:feedback.form",
							"quest_reviews",
							Array(
								"ACTIVE_ELEMENT" => "Y",
								"ADD_HREF_LINK" => "Y",
								"ADD_LEAD" => "N",
								"ALX_LINK_POPUP" => "N",
								"BBC_MAIL" => "",
								"CAPTCHA_TYPE" => "default",
								"CATEGORY_SELECT_NAME" => "Выберите категорию",
								"CHANGE_CAPTCHA" => "N",
								"CHECKBOX_TYPE" => "CHECKBOX",
								"CHECK_ERROR" => "Y",
								"COLOR_OTHER" => "#009688",
								"COLOR_SCHEME" => "BRIGHT",
								"COLOR_THEME" => "",
								"EVENT_TYPE" => "ALX_FEEDBACK_FORM",
								"FB_TEXT_NAME" => "",
								"FB_TEXT_SOURCE" => "PREVIEW_TEXT",
								"FORM_ID" => "1",
								"IBLOCK_ID" => "10",
								"IBLOCK_TYPE" => "quests",
								"INPUT_APPEARENCE" => array("DEFAULT"),
								"JQUERY_EN" => "N",
								"LINK_SEND_MORE_TEXT" => "Отправить ещё одно сообщение",
								"LOCAL_REDIRECT_ENABLE" => "N",
								"MASKED_INPUT_PHONE" => array(),
								"MESSAGE_OK" => "Ваше сообщение было успешно отправлено",
								"NAME_ELEMENT" => "FIO",
								"NOT_CAPTCHA_AUTH" => "Y",
								"PROPERTY_FIELDS" => array("QUEST","CODE_QUEST","RATING","FIO","FEEDBACK_TEXT"),
								"PROPERTY_FIELDS_REQUIRED" => array("QUEST","CODE_QUEST","RATING","FIO","FEEDBACK_TEXT"),
								"PROPS_AUTOCOMPLETE_EMAIL" => array(),
								"PROPS_AUTOCOMPLETE_NAME" => array("FIO"),
								"PROPS_AUTOCOMPLETE_PERSONAL_PHONE" => array(),
								"PROPS_AUTOCOMPLETE_VETO" => "N",
								"REQUIRED_SECTION" => "N",
								"SECTION_FIELDS_ENABLE" => "N",
								"SECTION_MAIL_ALL" => "info@places.test64383.ru",
								"SEND_IMMEDIATE" => "Y",
								"SEND_MAIL" => "N",
								"SHOW_LINK_TO_SEND_MORE" => "Y",
								"SHOW_MESSAGE_LINK" => "Y",
								"SPEC_CHAR" => "N",
								"USERMAIL_FROM" => "N",
								"USER_CONSENT" => "N",
								"USER_CONSENT_ID" => "0",
								"USER_CONSENT_INPUT_LABEL" => "",
								"USER_CONSENT_IS_CHECKED" => "Y",
								"USER_CONSENT_IS_LOADED" => "N",
								"USE_CAPTCHA" => "N",
								"WIDTH_FORM" => "100%",
								"QUEST_ID" => $arResult['POLL']['QUEST']['ARRAY']['ID'],
								"QUEST_NAME" => $arResult['POLL']['QUEST']['ARRAY']['NAME']." - ".$arResult['POLL']['QUEST']['ARRAY']['PROPERTY_SUBTITLE_VALUE'],
								"QUEST_CODE" => $arResult['TOKEN']
							)
						);?>
					</div>
				</div>
			</div>
			<div class="modal-overlay"></div>
		</div>
	<?endif;?>
<?else:?>
	<?if ($arResult['SHOW_INTRO']): ?>
		<div class="detail_quest_title title">
			<h1><?=$arResult['POLL']['QUEST']['ARRAY']['NAME']?></h1>
			<div class="subtitle"><?=$arResult['POLL']['QUEST']['ARRAY']['PROPERTY_SUBTITLE_VALUE']?></div>
		</div>
		<div class="detail_quest">
			<div class="detail_quest_info">
				<div class="text">
					<?=$arResult['POLL']['QUEST']['ARRAY']['DETAIL_TEXT']?>
				</div>
				<form method="POST" action="" enctype="multipart/form-data">
					<?= bitrix_sessid_post() ?>
					<div class="btn_block">
						<button type="submit" name="START_FIRST_QUESTION" value="Y" class="btn btn_play">Начинаем!</button>
					</div>
				</form>
			</div>
			<div class="detail_quest_image">
				<div class="image">
					<?if($arResult['POLL']['QUEST']['ARRAY']['PROPERTY_IMAGE_QUEST_VALUE']):?>
						<img src="<?=$arResult['POLL']['QUEST']['ARRAY']['PROPERTY_IMAGE_QUEST_VALUE']?>" alt="">
				<?else:?>
					<img src="<?=$arResult['POLL']['QUEST']['ARRAY']['PREVIEW_PICTURE']?>" alt="">
				<?endif;?>
				</div>
			</div>
		</div>
	<?elseif (!empty($arResult['ANSWER_RESULT']) && $arResult['ANSWER_RESULT']['tab'] == 'help'):?>
		<div class="title">
			<h1>Помощь</h1>
			<form method="POST" action="" enctype="multipart/form-data" class="control_quest">
				<?= bitrix_sessid_post() ?>
				<div class="control_quest_item">
					<div class="icon">
						<span><?=$arResult['QUESTION_NUMBER']?>/<?=$arResult['QUESTION_TOTAL']?></span>
						<?=SiteForms\QuestIcons::render('progress')?>
					</div>
					<div class="name">Прогресс</div>
				</div>
				<button type="submit" name="TAB" value="location" class="control_quest_item">
					<div class="icon">
						<?=SiteForms\QuestIcons::render('location')?>
					</div>
					<div class="name">О локации</div>
				</button>
				<button type="submit" name="TAB" value="question" class="control_quest_item">
					<div class="icon">
						<?=SiteForms\QuestIcons::render('question')?>
					</div>
					<div class="name">К вопросу</div>
				</button>
				<span class="control_quest_item active">
					<div class="icon">
						<?=SiteForms\QuestIcons::render('help')?>
					</div>
					<div class="name">Помощь</div>
				</span>
			</form>
		</div>
		<div class="detail_quest">
			<div class="detail_quest_info">
				<div class="detail_properties">
					<?foreach($arResult['QUESTION']['HELP'] as $help):?>
						<div class="detail_property">
							<div class="icon">
								<?if($help['DESCRIPTION'] == 'map'):?>
									<img src="<?=SITE_TEMPLATE_PATH?>/img/page_quest/help/item-1.svg" alt="">
								<?elseif($help['DESCRIPTION'] == 'food'):?>
									<img src="<?=SITE_TEMPLATE_PATH?>/img/page_quest/help/item-2.svg" alt="">
								<?elseif($help['DESCRIPTION'] == 'toilet'):?>
									<img src="<?=SITE_TEMPLATE_PATH?>/img/page_quest/help/item-3.svg" alt="">
								<?else:?>
									<img src="<?=SITE_TEMPLATE_PATH?>/img/page_quest/help/item-4.svg" alt="">
								<?endif;?>
							</div>
							<div class="text"><?=$help['VALUE']['TEXT']?></div>
						</div>
				<?endforeach;?>
			</div>
		</div>
	</div>
	<div class="help_block bg_gray">
		<form method="POST" action="" enctype="multipart/form-data">
			<div class="help_row">
				<div class="text">
					Возникли вопросы? Ознакомьтесь с разделом <a href="/howto/">Как это работает.</a>
				</div>
				<button type="submit" name="TAB" value="question" class="btn">Вернуться к квесту</button>
			</div>
		</form>
	</div>
<?elseif (!empty($arResult['ANSWER_RESULT']) && $arResult['ANSWER_RESULT']['tab'] == 'location'):?>
	<div class="title">
		<h1><?=$arResult['QUESTION']['PROPERTY_LOCATION_TITLE_VALUE']?></h1>
		<form method="POST" action="" enctype="multipart/form-data" class="control_quest">
			<?= bitrix_sessid_post() ?>
			<div class="control_quest_item">
				<div class="icon">
					<span><?=$arResult['QUESTION_NUMBER']?>/<?=$arResult['QUESTION_TOTAL']?></span>
					<?=SiteForms\QuestIcons::render('progress')?>
				</div>
				<div class="name">Прогресс</div>
			</div>
			<span class="control_quest_item active">
				<div class="icon">
					<?=SiteForms\QuestIcons::render('location')?>
				</div>
				<div class="name">О локации</div>
			</span>
			<button type="submit" name="TAB" value="question" class="control_quest_item">
				<div class="icon">
					<?=SiteForms\QuestIcons::render('question')?>
				</div>
				<div class="name">К вопросу</div>
			</button>
			<button type="submit" name="TAB" value="help" class="control_quest_item">
				<div class="icon">
					<?=SiteForms\QuestIcons::render('help')?>
				</div>
				<div class="name">Помощь</div>
			</button>
		</form>
	</div>

	<div class="detail_quest">
		<div class="detail_quest_info">
			<div class="text">
				<?echo htmlspecialcharsBack($arResult['QUESTION']['PROPERTY_LOCATION_TEXT_VALUE']['TEXT']);?>
			</div>
			<form method="POST" action="" enctype="multipart/form-data">
				<?= bitrix_sessid_post() ?>
				<div class="btn_block">
					<button type="submit" name="TAB" value="question" class="btn">Итак, вопрос!</button>
				</div>
			</form>
		</div>
		<div class="detail_quest_image">
			<?if(is_array($arResult['QUESTION']['PROPERTY_LOCATION_IMAGE_VALUE'])):?>
			<div class="image">
				<img src="<?=$arResult['QUESTION']['PROPERTY_LOCATION_IMAGE_VALUE']['SRC']?>" alt="">
				<?if($arResult['QUESTION']['PROPERTY_LOCATION_IMAGE_VALUE']['DESCRIPTION']):?>
					<div class="image_text"><?=$arResult['QUESTION']['PROPERTY_LOCATION_IMAGE_VALUE']['DESCRIPTION']?></div>
				<?endif;?>
			</div>
			<?endif;?>
		</div>
	</div>
	<?/*
	<div class="detail_quest">
		<div class="detail_quest_info">
			<div class="text">
				<?echo htmlspecialcharsBack($arResult['POLL']['QUEST']['ARRAY']['PROPERTY_LOCATION_TEXT_VALUE']['TEXT']);?>
			</div>
			<form method="POST" action="" enctype="multipart/form-data">
				<?= bitrix_sessid_post() ?>
				<div class="btn_block">
					<button type="submit" name="START_FIRST_QUESTION" value="Y" class="btn">Итак, вопрос!</button>
				</div>
			</form>
		</div>
		<div class="detail_quest_image">
			<?if(is_array($arResult['POLL']['QUEST']['ARRAY']['PROPERTY_LOCATION_IMAGE_VALUE'])):?>
			<div class="image">
				<img src="<?=$arResult['POLL']['QUEST']['ARRAY']['PROPERTY_LOCATION_IMAGE_VALUE']['SRC']?>" alt="">
				<?if($arResult['POLL']['QUEST']['ARRAY']['PROPERTY_LOCATION_IMAGE_VALUE']['DESCRIPTION']):?>
					<div class="image_text"><?=$arResult['POLL']['QUEST']['ARRAY']['PROPERTY_LOCATION_IMAGE_VALUE']['DESCRIPTION']?></div>
				<?endif;?>
			</div>
			<?endif;?>
		</div>
	</div>
	*/?>
<?else:?>
	<?if($arResult["ERROR"] == "Y"):?>
		<div class="title">
			<h1>Ошибка доступа!</h1>
		</div>
		<a href="/" class="btn">Вернуться на главную</a>
	<?else:?>
		<div class="title">
			<div class="question_title">
				<div class="question_number">Вопрос №<?=$arResult['QUESTION_NUMBER']?> <span>(осталось <?=$arResult['QUESTION_TOTAL']-$arResult['QUESTION_NUMBER']?>)</span></div>
				<div class="question_name"><?echo "<p>".$arResult['QUESTION']['DETAIL_TEXT']."</p>";?></div>
			</div>
			<form method="POST" action="" enctype="multipart/form-data" class="control_quest">
				<?= bitrix_sessid_post() ?>
				<div class="control_quest_item">
					<div class="icon">
						<span><?=$arResult['QUESTION_NUMBER']?>/<?=$arResult['QUESTION_TOTAL']?></span>
						<?=SiteForms\QuestIcons::render('progress')?>
					</div>
					<div class="name">Прогресс</div>
				</div>
				<button type="submit" name="TAB" value="location" class="control_quest_item">
					<div class="icon">
						<?=SiteForms\QuestIcons::render('location')?>
					</div>
					<div class="name">О локации</div>
				</button>
				<span class="control_quest_item active">
					<div class="icon">
						<?=SiteForms\QuestIcons::render('question')?>
					</div>
					<div class="name">К вопросу</div>
				</span>
				<button type="submit" name="TAB" value="help" class="control_quest_item">
					<div class="icon">
						<?=SiteForms\QuestIcons::render('help')?>
					</div>
					<div class="name">Помощь</div>
				</button>
			</form>
		</div>
		<?if (!empty($arResult['QUESTION'])):?>
			<form method="POST" action="" enctype="multipart/form-data">
				<?= bitrix_sessid_post() ?>
				<input type="hidden" name="FAIL_COUNT" value="0">
				<div class="question_item <?echo (!empty($arResult['ANSWER_RESULT']) && ($arResult['ANSWER_RESULT']['is_correct'] || $arResult['ANSWER_RESULT']['skipped']))? ' disabled_question':'';?>">
					<div class="question_item_input">
						<?if (!empty($arResult['ANSWER_RESULT']) && ($arResult['ANSWER_RESULT']['is_correct'] || $arResult['ANSWER_RESULT']['skipped'])):?>
							<div class="input disabled_input">
								<label for="form_text">Введите ответ здесь</label>
								<input type="text" id="ANSWER" name="ANSWER" value="<?=$arResult['ANSWER_RESULT']['answer']?>" placeholder="" readonly="">
							</div>
						<?else:?>
							<?if (!empty($arResult['ANSWER_RESULT']) && $arResult['ANSWER_RESULT']['answer'] && $arResult['ANSWER_RESULT']['is_correct'] == false):?>
								<div class="input error">
									<label for="form_text">Введите ответ здесь</label>
									<input type="text" id="ANSWER" name="ANSWER" value="<?=$arResult['ANSWER_RESULT']['answer']?>" placeholder="">
								</div>
								<?if (is_array($arResult['ANSWER_RESULT']['hints']) && in_array(false, $arResult['ANSWER_RESULT']['hints'])):?>
									<div class="question_error">
										<div>Ваш ответ "<span><?=$arResult['ANSWER_RESULT']['answer']?></span>" неверный! Попробуйте еще раз или воспользуйтесь подсказкой.</div>
									</div>
							<?else:?>
									<div class="question_error">
										<div>Ваш ответ "<span><?=$arResult['ANSWER_RESULT']['answer']?></span>" неверен, попробуйте ещё раз.</div>
									</div>
							<?endif;?>
						<?else:?>
							<div class="input">
								<label for="form_text">Введите ответ здесь</label>
								<input type="text" id="ANSWER" name="ANSWER" value="<?=$arResult['ANSWER_RESULT']['answer']?>" placeholder="">
							</div>
						<?endif;?>
						<div class="question_item_btn">
							<input type="submit" class="btn question_submit" name="ANSWER_SUBMIT" value="Проверить" disabled="disabled">
							<button type="submit" class="btn btn_light mobile_none" name="SKIP_QUESTION" value="1"<?echo (!is_array($arResult['ANSWER_RESULT']['hints']) || (is_array($arResult['ANSWER_RESULT']['hints']) && in_array(false, $arResult['ANSWER_RESULT']['hints'])))? ' disabled="disabled"':'';?>>
								<?=SiteForms\QuestIcons::render('skip')?>
								<span>Не могу ответить</span>
							</button>
						</div>
					<?endif;?>
				</div>
				<div class="question_item_help">
					<?php for ($i = 1; $i <= 3; $i++): ?>
						<?php if($arResult['QUESTION']["PROPERTY_HINT_{$i}_VALUE"]):?>
							<?php if (!($arResult['ANSWER_RESULT']['hints'][$i - 1] ?? false)): ?>
								<?php if ($i > 1 && (!isset($arResult['ANSWER_RESULT']['hints']) || !($arResult['ANSWER_RESULT']['hints'][$i - 2] ?? false))): ?>
									<div class="help_item">
										<div class="btn help_item_btn">
											<div class="icon"></div>
											<div class="name">
												<span>Подсказка №<?=$i?></span>
											</div>
										</div>
									</div>
								<?php else: ?>
									<div class="help_item">
										<button type="submit" name="USE_HINT" value="<?= $i ?>" class="btn help_item_btn">
										<div class="icon"></div>
										<div class="name">
											<span>Подсказка №<?=$i?></span>
										</div>
									</button>
								</div>
							<?php endif; ?>
						<?php else: ?>
							<div class="help_item active">
								<div class="btn help_item_btn">
									<div class="icon"></div>
									<div class="name">
										<span>Подсказка №<?=$i?></span>
										<span>(Использована)</span>
									</div>
								</div>
								<div class="text"><?= $arResult['QUESTION']["PROPERTY_HINT_{$i}_VALUE"] ?></div>
							</div>
						<?php endif; ?>
					<?php endif; ?>
				<?php endfor; ?>
			</div>
			<?if (empty($arResult['ANSWER_RESULT']) || (!empty($arResult['ANSWER_RESULT']) && $arResult['ANSWER_RESULT']['is_correct'] == false && $arResult['ANSWER_RESULT']['skipped'] == false)):?>
				<div class="question_item_btn mobile_flex">
					<button type="submit" class="btn btn_light" name="SKIP_QUESTION" value="1"<?echo (!is_array($arResult['ANSWER_RESULT']['hints']) || (is_array($arResult['ANSWER_RESULT']['hints']) && in_array(false, $arResult['ANSWER_RESULT']['hints'])))? ' disabled="disabled"':'';?>>
						<?=SiteForms\QuestIcons::render('skip')?>
						<span>Не могу ответить</span>
					</button>
			</div>
			<?endif;?>
		</div>
	</form>
<?endif;?>

			<?if (!empty($arResult['ANSWER_RESULT']) && ($arResult['ANSWER_RESULT']['is_correct'] || $arResult['ANSWER_RESULT']['skipped'])):?>
				<div class="question_success bg_gray">
					<div class="container">
						<form method="POST" action="" enctype="multipart/form-data">
							<?= bitrix_sessid_post() ?>
							<div class="detail_quest">
								<div class="detail_quest_info">
									<?if (is_array($arResult['ANSWER_RESULT']['hints']) && in_array(true, $arResult['ANSWER_RESULT']['hints'])):?>
										<div class="question_success_title">
											<span>Вы использовали подсказку</span>
										</div>
									<?else:?>
										<div class="question_success_title question_great_title">
											<span>Поздравляем!</span>
										</div>
									<?endif;?>
									<div class="text">
										<?=$arResult['CORRECT_EXPLANATION']?>
									</div>
									<div class="btn_block">
										<button name="NEXT_STEP" value="Y" class="btn">Двигаемся дальше!</button>
									</div>
								</div>
							<div class="detail_quest_image">
								<?if($arResult['CORRECT_EXPLANATION_IMAGE']):?>
									<div class="image">
										<img src="<?=$arResult['CORRECT_EXPLANATION_IMAGE']?>" alt="">
									</div>
							<?endif;?>
							</div>
						</div>
					</form>
				</div>
			</div>
		<?endif;?>
	<?endif;?>
<?endif;?>
</div>
<?php if ($_REQUEST["AJAX_CALL"] == "Y"): ?>
	<script>
		var componentSection = document.getElementById('detail_quest');
		if (componentSection) {
			componentSection.scrollIntoView({
				behavior: 'smooth',
				block: 'start'
			});
		}
	</script>
<?php endif; ?>
