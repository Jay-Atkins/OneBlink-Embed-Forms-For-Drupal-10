<?php

namespace Drupal\oneblink_embed\Plugin\Block;

use Drupal\Component\Serialization\Json;
use Drupal\Core\Block\BlockBase;
use Drupal\Core\Form\FormStateInterface;

/**
 * Provides a OneBlink form embed block.
 *
 * @Block(
 *   id = "oneblink_form_block",
 *   admin_label = @Translation("OneBlink Form"),
 *   category = @Translation("OneBlink")
 * )
 */
class OneBlinkFormBlock extends BlockBase {

  /**
   * {@inheritdoc}
   */
  public function defaultConfiguration() {
    return [
      'form_id' => '',
      'forms_app_id' => '',
      'submission_redirect_url' => '',
      'cancel_redirect_url' => '',
      'payment_receipt_url' => '',
      'payment_form_url' => '',
      'calendar_booking_form_url' => '',
      'calendar_booking_reschedule_form_url' => '',
      'calendar_booking_cancel_form_url' => '',
      'external_id' => '',
      'pre_fill_data' => '',
      'token' => '',
      'scrollable_container_id' => '',
      'style_variant' => 'default',
      'wrapper_id' => uniqid('oneblink_'),
    ] + parent::defaultConfiguration();
  }

  /**
   * Gets a nested config form value with a top-level fallback.
   */
  protected function getConfigFormValue(FormStateInterface $form_state, array $path, string $fallback_key) {
    $value = $form_state->getValue($path);
    if ($value !== NULL) {
      return $value;
    }
    return $form_state->getValue($fallback_key);
  }

  /**
   * {@inheritdoc}
   */
  public function blockForm($form, FormStateInterface $form_state) {
    $form = parent::blockForm($form, $form_state);
    $config = $this->configuration;
    $module_path = \base_path() . \Drupal::service('extension.list.module')->getPath('oneblink_embed');
    $logo_url = $module_path . '/images/oneblink-logo.jpeg';

    $form['#attributes']['class'][] = 'oneblink-admin-form';
    $form['#attached']['library'][] = 'oneblink_embed/admin';

    $form['oneblink_intro'] = [
      '#type' => 'container',
      '#attributes' => [
        'class' => ['oneblink-admin-hero'],
      ],
      'content' => [
        '#markup' => '
          <div class="oneblink-admin-hero__brand">
            <span class="oneblink-admin-hero__eyebrow">OneBlink block setup</span>
            <img class="oneblink-admin-hero__logo" src="' . $logo_url . '" alt="OneBlink" />
          </div>
          <div class="oneblink-admin-hero__content">
            <h2 class="oneblink-admin-hero__title">Configure your embedded form</h2>
            <p class="oneblink-admin-hero__text">Set the form ID, choose a presentation style, and optionally add redirects or advanced options. Default styling keeps the embed free from the NSW stylesheet.</p>
            <div class="oneblink-admin-hero__chips">
              <span class="oneblink-admin-chip">Friendly setup</span>
              <span class="oneblink-admin-chip">Accordion layout</span>
              <span class="oneblink-admin-chip">Safe styling toggle</span>
            </div>
          </div>',
      ],
    ];

    $form['setup'] = [
      '#type' => 'details',
      '#title' => $this->t('Form setup'),
      '#open' => TRUE,
      '#attributes' => [
        'class' => ['oneblink-admin-card', 'oneblink-admin-card--primary'],
      ],
      '#description' => $this->t('Start here with the required settings for your embedded OneBlink form.'),
    ];

    $form['setup']['form_id'] = [
      '#type' => 'number',
      '#title' => $this->t('Form ID'),
      '#required' => TRUE,
      '#default_value' => $config['form_id'] ?? '',
      '#description' => $this->t('Example: 31165'),
    ];

    $form['setup']['forms_app_id'] = [
      '#type' => 'number',
      '#title' => $this->t('Forms App ID'),
      '#default_value' => $config['forms_app_id'] ?? '',
      '#description' => $this->t('Optional. Leave blank to use the normal OneBlink behaviour.'),
    ];

    $form['setup']['scrollable_container_id'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Scrollable container ID'),
      '#default_value' => $config['scrollable_container_id'] ?? '',
      '#description' => $this->t('Optional. Enter the HTML id without the # if the form should scroll within a specific container.'),
    ];

    $form['styling'] = [
      '#type' => 'details',
      '#title' => $this->t('Display and styling'),
      '#open' => TRUE,
      '#attributes' => [
        'class' => ['oneblink-admin-card'],
      ],
      '#description' => $this->t('Choose how the front-end form should look when this block is displayed.'),
    ];

    $form['styling']['style_variant'] = [
      '#type' => 'radios',
      '#title' => $this->t('Style preset'),
      '#default_value' => $config['style_variant'] ?? 'default',
      '#options' => [
        'default' => $this->t('Use OneBlink default styling'),
        'nsw_design' => $this->t('Use NSW Design styling'),
      ],
      '#description' => $this->t('Default styling does not attach the NSW stylesheet. NSW styling attaches the included NSW-themed stylesheet only for this styled block.'),
    ];

    $form['styling']['style_help'] = [
      '#markup' => '
        <div class="oneblink-admin-style-grid">
          <div class="oneblink-admin-style-card">
            <div class="oneblink-admin-style-card__title">OneBlink default</div>
            <p>Uses the standard OneBlink presentation and ignores the NSW stylesheet completely.</p>
          </div>
          <div class="oneblink-admin-style-card">
            <div class="oneblink-admin-style-card__title">NSW Design</div>
            <p>Attaches the included NSW stylesheet and applies it only when this preset is selected.</p>
          </div>
        </div>',
      '#weight' => 20,
    ];

    $form['routing'] = [
      '#type' => 'details',
      '#title' => $this->t('Redirects and user flow'),
      '#open' => FALSE,
      '#attributes' => [
        'class' => ['oneblink-admin-card'],
      ],
      '#description' => $this->t('Optional URLs used after submission, cancellation, payments, or calendar actions.'),
    ];

    $form['routing']['submission_redirect_url'] = [
      '#type' => 'url',
      '#title' => $this->t('Submission redirect URL'),
      '#default_value' => $config['submission_redirect_url'] ?? '',
      '#description' => $this->t('Where the user is sent after a successful submission.'),
    ];

    $form['routing']['cancel_redirect_url'] = [
      '#type' => 'url',
      '#title' => $this->t('Cancel redirect URL'),
      '#default_value' => $config['cancel_redirect_url'] ?? '',
      '#description' => $this->t('Where the user is sent if they cancel the form.'),
    ];

    $form['routing']['payment_receipt_url'] = [
      '#type' => 'url',
      '#title' => $this->t('Payment receipt URL'),
      '#default_value' => $config['payment_receipt_url'] ?? '',
    ];

    $form['routing']['payment_form_url'] = [
      '#type' => 'url',
      '#title' => $this->t('Payment form URL'),
      '#default_value' => $config['payment_form_url'] ?? '',
    ];

    $form['routing']['calendar_booking_form_url'] = [
      '#type' => 'url',
      '#title' => $this->t('Calendar booking form URL'),
      '#default_value' => $config['calendar_booking_form_url'] ?? '',
    ];

    $form['routing']['calendar_booking_reschedule_form_url'] = [
      '#type' => 'url',
      '#title' => $this->t('Calendar booking reschedule form URL'),
      '#default_value' => $config['calendar_booking_reschedule_form_url'] ?? '',
    ];

    $form['routing']['calendar_booking_cancel_form_url'] = [
      '#type' => 'url',
      '#title' => $this->t('Calendar booking cancel form URL'),
      '#default_value' => $config['calendar_booking_cancel_form_url'] ?? '',
    ];

    $form['advanced'] = [
      '#type' => 'details',
      '#title' => $this->t('Advanced options'),
      '#open' => FALSE,
      '#attributes' => [
        'class' => ['oneblink-admin-card'],
      ],
      '#description' => $this->t('Optional developer-oriented settings for pre-fill data, private forms, and external matching.'),
    ];

    $form['advanced']['external_id'] = [
      '#type' => 'textfield',
      '#title' => $this->t('External ID'),
      '#default_value' => $config['external_id'] ?? '',
      '#description' => $this->t('Optional identifier used to match the submission with a record in another system.'),
    ];

    $form['advanced']['pre_fill_data'] = [
      '#type' => 'textarea',
      '#title' => $this->t('Pre-fill JSON'),
      '#default_value' => $config['pre_fill_data'] ?? '',
      '#description' => $this->t('Optional JSON object. Example: {"fullname":"Jane Citizen"}'),
      '#rows' => 6,
    ];

    $form['advanced']['token'] = [
      '#type' => 'textarea',
      '#title' => $this->t('Private form token'),
      '#default_value' => $config['token'] ?? '',
      '#description' => $this->t('Only required when submitting a private form that needs a signed token.'),
      '#rows' => 4,
    ];

    $form['help'] = [
      '#type' => 'container',
      '#attributes' => [
        'class' => ['oneblink-admin-help'],
      ],
      'content' => [
        '#markup' => '
          <div class="oneblink-admin-help__title">Helpful notes</div>
          <ul>
            <li>Use <strong>Form setup</strong> for the essential embed values.</li>
            <li>Use <strong>Display and styling</strong> to switch cleanly between default OneBlink and NSW styling.</li>
            <li>The NSW stylesheet is only attached when <strong>Use NSW Design styling</strong> is selected.</li>
          </ul>',
      ],
    ];

    return $form;
  }

  /**
   * {@inheritdoc}
   */
  public function blockValidate($form, FormStateInterface $form_state) {
    $pre_fill_data = trim((string) $this->getConfigFormValue($form_state, ['advanced', 'pre_fill_data'], 'pre_fill_data'));
    if ($pre_fill_data !== '') {
      json_decode($pre_fill_data);
      if (json_last_error() !== JSON_ERROR_NONE) {
        $form_state->setErrorByName('advanced][pre_fill_data', $this->t('Pre-fill JSON must be valid JSON.'));
      }
    }
  }

  /**
   * {@inheritdoc}
   */
  public function blockSubmit($form, FormStateInterface $form_state) {
    $keys = [
      'form_id',
      'forms_app_id',
      'style_variant',
      'submission_redirect_url',
      'cancel_redirect_url',
      'payment_receipt_url',
      'payment_form_url',
      'calendar_booking_form_url',
      'calendar_booking_reschedule_form_url',
      'calendar_booking_cancel_form_url',
      'external_id',
      'pre_fill_data',
      'token',
      'scrollable_container_id',
    ];

    $value_paths = [
      'form_id' => ['setup', 'form_id'],
      'forms_app_id' => ['setup', 'forms_app_id'],
      'scrollable_container_id' => ['setup', 'scrollable_container_id'],
      'style_variant' => ['styling', 'style_variant'],
      'submission_redirect_url' => ['routing', 'submission_redirect_url'],
      'cancel_redirect_url' => ['routing', 'cancel_redirect_url'],
      'payment_receipt_url' => ['routing', 'payment_receipt_url'],
      'payment_form_url' => ['routing', 'payment_form_url'],
      'calendar_booking_form_url' => ['routing', 'calendar_booking_form_url'],
      'calendar_booking_reschedule_form_url' => ['routing', 'calendar_booking_reschedule_form_url'],
      'calendar_booking_cancel_form_url' => ['routing', 'calendar_booking_cancel_form_url'],
      'external_id' => ['advanced', 'external_id'],
      'pre_fill_data' => ['advanced', 'pre_fill_data'],
      'token' => ['advanced', 'token'],
    ];

    foreach ($keys as $key) {
      $path = $value_paths[$key] ?? [$key];
      $this->configuration[$key] = $this->getConfigFormValue($form_state, $path, $key);
    }

    if (empty($this->configuration['wrapper_id'])) {
      $this->configuration['wrapper_id'] = uniqid('oneblink_');
    }
  }

  /**
   * {@inheritdoc}
   */
  public function build() {
    $config = $this->configuration;
    $wrapper_id = $config['wrapper_id'];
    $style_variant = $config['style_variant'] ?? 'default';

    $options = [
      'selector' => '#' . $wrapper_id,
      'formId' => (int) $config['form_id'],
    ];

    if (!empty($config['forms_app_id'])) {
      $options['formsAppId'] = (int) $config['forms_app_id'];
    }
    if (!empty($config['submission_redirect_url'])) {
      $options['submissionRedirectUrl'] = $config['submission_redirect_url'];
    }
    if (!empty($config['cancel_redirect_url'])) {
      $options['cancelRedirectUrl'] = $config['cancel_redirect_url'];
    }
    if (!empty($config['payment_receipt_url'])) {
      $options['paymentReceiptUrl'] = $config['payment_receipt_url'];
    }
    if (!empty($config['payment_form_url'])) {
      $options['paymentFormUrl'] = $config['payment_form_url'];
    }
    if (!empty($config['calendar_booking_form_url'])) {
      $options['calendarBookingFormUrl'] = $config['calendar_booking_form_url'];
    }
    if (!empty($config['calendar_booking_reschedule_form_url'])) {
      $options['calendarBookingRescheduleFormUrl'] = $config['calendar_booking_reschedule_form_url'];
    }
    if (!empty($config['calendar_booking_cancel_form_url'])) {
      $options['calendarBookingCancelFormUrl'] = $config['calendar_booking_cancel_form_url'];
    }
    if (!empty($config['external_id'])) {
      $options['externalId'] = $config['external_id'];
    }
    if (!empty($config['pre_fill_data'])) {
      $options['preFillData'] = Json::decode($config['pre_fill_data']);
    }
    if (!empty($config['token'])) {
      $options['token'] = $config['token'];
    }
    if (!empty($config['scrollable_container_id'])) {
      $options['scrollableContainerId'] = $config['scrollable_container_id'];
    }

    $libraries = ['oneblink_embed/oneblink'];
    $wrapper_classes = ['oneblink-embed'];

    if ($style_variant === 'nsw_design') {
      $libraries[] = 'oneblink_embed/oneblink_nsw_design';
      $wrapper_classes[] = 'oneblink-embed--nsw';
    }

    return [
      '#type' => 'container',
      '#attributes' => [
        'class' => $wrapper_classes,
      ],
      'form_target' => [
        '#markup' => '<div id="' . $wrapper_id . '"></div>',
      ],
      '#attached' => [
        'library' => $libraries,
        'drupalSettings' => [
          'oneblinkEmbed' => [
            $wrapper_id => $options,
          ],
        ],
      ],
      '#cache' => [
        'max-age' => 0,
      ],
    ];
  }

}
