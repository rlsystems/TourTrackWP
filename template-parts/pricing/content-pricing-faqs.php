<?php
$faqs = get_field('faqs');
?>

<section class="pricing-questions">
  <div class="pricing-questions__content">
    <h2 class="pricing-questions__content__title title-secondary">
      Frequently Asked Questions
    </h2>
    <div class="pricing-questions__content__grid">
      <?php
      if ($faqs) {
        foreach ($faqs as $faq) {
          $question = $faq['question'];
          $answer = $faq['answer'];
      ?>
          <!-- FAQ -->
          <div class="question-card">
            <h3 class="question-card__question">
              <?php echo $question; ?>
            </h3>
            <div class="question-card__answer">
              <?php echo $answer; ?>
            </div>
          </div>

      <?php
        }
      } ?>
    </div>
  </div>
</section>