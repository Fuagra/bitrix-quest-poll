<?php
/**
 * Иконки панели управления прохождением квеста.
 * Компактные inline-SVG в фирменных цветах шаблона, чтобы разметка
 * экранов оставалась читаемой.
 */
namespace SiteForms;

class QuestIcons
{
	private const COLORS = [
		'gray'   => '#C3C9D3',
		'dark'   => '#9FA9B8',
		'accent' => '#FFA14A',
	];

	public static function render(string $name): string
	{
		switch ($name) {
			case 'progress':
				// круговой индикатор с галочкой
				return '<svg width="30" height="30" viewBox="0 0 30 30" fill="none" xmlns="http://www.w3.org/2000/svg">'
					. '<circle cx="15" cy="15" r="13.5" stroke="' . self::COLORS['gray'] . '" stroke-width="1.8"/>'
					. '<path d="M9 15.5L13 19.5L21 10.5" stroke="' . self::COLORS['dark'] . '" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>';
			case 'location':
				// геометка (метка на карте)
				return '<svg width="25" height="26" viewBox="0 0 25 26" fill="none" xmlns="http://www.w3.org/2000/svg">'
					. '<path d="M12.5 1C7.8 1 4 4.8 4 9.5C4 15.6 12.5 24.5 12.5 24.5C12.5 24.5 21 15.6 21 9.5C21 4.8 17.2 1 12.5 1Z" stroke="' . self::COLORS['dark'] . '" stroke-width="1.8"/>'
					. '<circle cx="12.5" cy="9.5" r="3.2" stroke="' . self::COLORS['gray'] . '" stroke-width="1.8"/></svg>';
			case 'question':
				// лампочка — переход к самому вопросу
				return '<svg width="25" height="26" viewBox="0 0 25 26" fill="none" xmlns="http://www.w3.org/2000/svg">'
					. '<path d="M12.5 2C7.8 2 4 5.8 4 10.5C4 13.8 6.5 15.8 7.5 17.5H17.5C18.5 15.8 21 13.8 21 10.5C21 5.8 17.2 2 12.5 2Z" stroke="' . self::COLORS['dark'] . '" stroke-width="1.8" stroke-linejoin="round"/>'
					. '<path d="M9 20.5H16M10 24H15" stroke="' . self::COLORS['gray'] . '" stroke-width="1.8" stroke-linecap="round"/></svg>';
			case 'help':
				// облачко диалога
				return '<svg width="25" height="26" viewBox="0 0 25 26" fill="none" xmlns="http://www.w3.org/2000/svg">'
					. '<path d="M12.5 2.5C6.7 2.5 2 6.9 2 12.3C2 15.1 3.4 17.6 5.6 19.2L4.8 23.2L8.9 21C10 21.4 11.2 21.6 12.5 21.6C18.3 21.6 23 17.2 23 11.8C23 6.4 18.3 2.5 12.5 2.5Z" stroke="' . self::COLORS['dark'] . '" stroke-width="1.8" stroke-linejoin="round"/>'
					. '<circle cx="8.8" cy="11.5" r="1.1" fill="' . self::COLORS['gray'] . '"/><circle cx="12.5" cy="11.5" r="1.1" fill="' . self::COLORS['gray'] . '"/><circle cx="16.2" cy="11.5" r="1.1" fill="' . self::COLORS['gray'] . '"/></svg>';
			case 'skip':
				// пропуск вопроса
				return '<svg width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg">'
					. '<circle cx="14" cy="14" r="12.5" stroke="' . self::COLORS['accent'] . '" stroke-width="1.8"/>'
					. '<path d="M9 14H19M15 9.5L19.5 14L15 18.5" stroke="' . self::COLORS['accent'] . '" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>';
			default:
				return '';
		}
	}
}
