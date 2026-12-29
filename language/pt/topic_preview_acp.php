<?php
/**
*
* Topic Preview [Portuguese]
*
* @copyright (c) 2013 Matt Friedman
* @license GNU General Public License, version 2 (GPL-2.0)
*
*/

/**
* DO NOT CHANGE
*/
if (!defined('IN_PHPBB'))
{
	exit;
}

if (empty($lang) || !is_array($lang))
{
	$lang = array();
}

// DEVELOPERS PLEASE NOTE
//
// All language files should use UTF-8 as their encoding and the files must not contain a BOM.
//
// Placeholders can now contain order information, e.g. instead of
// 'Page %s of %s' you can (and should) write 'Page %1$s of %2$s', this allows
// translators to re-order the output of data while ensuring it remains correct
//
// You do not need this where single placeholders are used, e.g. 'Message %d' is fine
// equally where a string contains only two placeholders which are used to wrap text
// in a url you again do not need to specify an order e.g., 'Click %sHERE%s' is fine

$lang = array_merge($lang, array(
	'TOPIC_PREVIEW'					=> 'Pré-Visualização de Tópicos',
	'TOPIC_PREVIEW_EXPLAIN'			=> 'A Pré-Visualização de Tópicos mostra um pequeno excerto da primeira mensagem ao passar o rato sobre o título de um tópico.',
	'TOPIC_PREVIEW_SETTINGS'		=> 'Definições da Pré-Visualização de Tópicos',
	'TOPIC_PREVIEW_LENGTH'			=> 'Tamanho do texto da pré-visualização',
	'TOPIC_PREVIEW_LENGTH_EXPLAIN'	=> 'Introduza o número de caracteres a mostrar na caixa de pré-visualização do tópico (o valor predefinido é 150). O valor 0 desativa esta funcionalidade.',
	'TOPIC_PREVIEW_STRIP'			=> 'BBCodes a ocultar nas pré-visualizações',
	'TOPIC_PREVIEW_STRIP_EXPLAIN'	=> 'Indique os BBCodes cujo conteúdo pretende remover da pré-visualização (por exemplo, BBCodes de spoiler e de texto oculto). Separe vários BBCodes com o caráter |, por exemplo: spoiler|hide|code',
	'TOPIC_PREVIEW_AVATARS'			=> 'Mostrar avatares nas pré-visualizações',
	'TOPIC_PREVIEW_LAST_POST'		=> 'Mostrar “Última Mensagem” nas pré-visualizações',
	'TOPIC_PREVIEW_RICH_TEXT'		=> 'Mostrar pré-visualizações com formatação',
	'TOPIC_PREVIEW_RICH_TEXT_EXPLAIN'=> 'As pré-visualizações mostram o conteúdo formatado, com todos os BBCodes. Quando desativado, mostram apenas texto simples.',
	'TOPIC_PREVIEW_RICH_ATT'		=> 'Mostrar anexos nas pré-visualizações com formatação',
	'TOPIC_PREVIEW_RICH_ATT_EXPLAIN'=> 'Mostra os ficheiros anexados nas pré-visualizações com formatação. Desative esta opção para reduzir a carga no servidor.',
	'CHARS'							=> 'Caracteres',

	'TOPIC_PREVIEW_STYLE_SETTINGS'	=> 'Definições de Estilo da Pré-Visualização de Tópicos',
	'TOPIC_PREVIEW_WIDTH'			=> 'Largura das pré-visualizações (em píxeis)',
	'TOPIC_PREVIEW_DELAY'			=> 'Atraso antes de mostrar as pré-visualizações (em milissegundos)',
	'TOPIC_PREVIEW_DRIFT'			=> 'Efeito de deslizamento animado (em píxeis)',
	'TOPIC_PREVIEW_DRIFT_EXPLAIN'	=> 'Amplitude da animação vertical ao desaparecer (use valores negativos para inverter a direção).',
	'TOPIC_PREVIEW_THEME'			=> 'Tema para %s',
	'TOPIC_PREVIEW_THEME_EXPLAIN'	=> 'Escolha um tema de pré-visualização de tópicos para %s.',
	'THEME'							=> '',
	'MILLISECOND'					=> 'ms',
));
