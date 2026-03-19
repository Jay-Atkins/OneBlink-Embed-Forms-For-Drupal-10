(function (Drupal, once, drupalSettings) {

  Drupal.behaviors.oneblinkEmbed = {
    attach: function (context) {

      const forms = drupalSettings.oneblinkEmbed || {};

      Object.keys(forms).forEach(function (id) {

        once('oneblink', document.getElementById(id)).forEach(function () {

          if (!window.OneBlinkForms) {
            console.error("OneBlinkForms CDN not loaded");
            return;
          }

          window.OneBlinkForms.render(forms[id]);

        });

      });

    }
  };

})(Drupal, once, drupalSettings);