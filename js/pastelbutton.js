/*
=============================================================
= IMPORTANT : MODIFIER LA VARIABLE pastelButtonAbsolutePath =
=============================================================

PastelButton v1.1
http://blog.pastel.pro

Changelog :
	v0.1 -> v0.2 :
		- création de la fonction pastelButton
		- ne recrée pas le bouton une 2ème fois si on appelle pastelButton plusieurs fois
		- ne crée pas le bouton s'il n'est pas visible (sinon width et height sont erronés)
		- suppression du lancement automatique pour les éléments de classe pastelButton
		- passage en jQuery au lieu de $
		- création d'une version compressée
		
	v0.2 -> v1.0 :
	  - Ajout du hack css3 pour IE (merci à http://css3pie.com) : maintenant pastelButton devient pleinement fonctionnel sur tous les navigateurs
	  - .pastelButton * {position: relative}
	  
	v1.0 -> v1.1 :
	  - PIE passe en version 1.0beta2, application du plugin que pour IE8 car il y a des bugs avec IE7
	  - remplacement de {background:"none",border:"none"} par {backgroundColor: 'transparent', borderColor: 'transparent'} pour IE9
*/

var pastelButtonAbsolutePath = '/pastel/library/PastelButton/v1.1'; // ne pas mettre de / à la fin


jQuery.fn.pastelButton = function()
{
	jQuery(this).each(function(){
		if (!jQuery(this).is(':hidden') && !jQuery(this).is('.pastelButtonCreated'))
		{
			
			// Supression des css qui avaient été mis au cas où JS est désactivé
			jQuery(this).css({
				backgroundColor: 'transparent',
				borderColor: 'transparent'
			}); // Ne pas utiliser {background:"none",border:"none"} car ça ne marche pas avec IE9
			
			
			// Récupération des valeurs
			var text = jQuery(this).text() || jQuery(this).val();
			var tagName = this.tagName;
			var style = jQuery(this).attr('style');
			var width = jQuery(this).width();
			var height = jQuery(this).height();
			
			
			// Création du nouveau bouton
			if (tagName == 'BUTTON' || tagName == 'SUBMIT' || tagName == 'A') tagName = 'SPAN';
			button = jQuery('<'+tagName+'>').insertAfter(this).addClass(this.className + ' pastelButtonCreated').attr('id',this.id).attr('title',this.title);
			if (!(style == '')) button.attr('style', style);
			button.wrapInner(jQuery('<span class="level1"><span class="level2">'+text+'</span></span>'));
		
			
			// Alignements
			if (jQuery(this).is('.valignTop')) // si on a rajouté la classe valignTop
				var textPaddingTop = 2;
			else if (jQuery(this).is('.valignBottom')) // si on a rajouté la classe valignBottom
				var textPaddingTop = height - button.find('.level2').height() + 2;
			else // sinon le texte est affiché au milieu par défaut
				var textPaddingTop = (height - button.find('.level2').height()) / 2 + 2;
				
			button.find('.level1').width(width); // pour rendre toute la zone clicable sur IE dans certaines conditions
			button.find('.level2').height(height-textPaddingTop).css('padding-top', textPaddingTop+'px');
			
			
			// On fait remarcher les boutons submit et les liens par javascript
			if (jQuery(this).is(':submit'))
			{
				button.click(function(){
					button.parents('form').submit();
				});
			}
			if (jQuery(this).is('a'))
			{
				var href = jQuery(this).attr('href');
				if (!(href == '') && !(href == '#'))
				{
					button.find('.level1').click(function(){
						parent.location.href=href;
					});
				}
			}
			
			// suppression du bouton original
			jQuery(this).remove();
			
			
			// Ajout du hack css3 pour IE
			if (jQuery.browser.msie && parseInt(jQuery.browser.version) == 8)
				button.find('*').css('behavior', 'url('+pastelButtonAbsolutePath+'/PIE.htc)');

		}
	});
};