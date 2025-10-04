<?php include 'header.php'; ?>

<!-- ✅ FAQ PAGE CONTAINER -->
<div class="container" style="margin-top: 120px;">

<!-- ✅ Glowing Title Section (Below Header) -->
<div class="container" style="margin-top: 120px;">
  <div class="d-flex justify-content-center">
    <div class="d-inline-flex align-items-center justify-content-center w-100 px-5 py-4 glow-title-box" style="
      max-width: 900px;
      background: rgba(0, 255, 255, 0.07);
      backdrop-filter: blur(12px);
      -webkit-backdrop-filter: blur(12px);
      border-radius: 20px;
      border: 1px solid rgba(0, 255, 255, 0.3);
      box-shadow: 0 0 20px rgba(0, 255, 255, 0.25);
      margin-bottom: 80px;">
      <h2 style="
        font-size: 2.6rem;
        color: white;
        font-family: fangsong;
        text-shadow: 0 0 5px black, 0 0 10px black;
        margin: 0;
        letter-spacing: 1.2px;">
        ❓ Frequently Asked Questions
      </h2>
    </div>
  </div>
</div>

<!-- 📂 BROWSE BY TOPIC -->
<h4 class="text-white text-center mb-4" style="text-shadow: 0 0 6px #0ff; margin-bottom: 65px;">Browse by Topic</h4>
<div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 gy-4 gx-4 justify-content-center" id="topicsRow">

<?php
$topics = [
  ["🧠", "Understanding AI Tools", "understanding"],
  ["📚", "Choosing the Right Book", "books"],
  ["🔗", "Broken Links or Errors", "links"],
  ["📱", "Mobile Compatibility", "mobile"],
  ["📤", "Suggesting Tools/Books", "suggest"],
  ["🛠️", "Website Features & Feedback", "features"]
];
foreach ($topics as $topic) {
  echo '
  <div class="col-md-4 col-sm-6">
    <div class="p-4 rounded-4 text-center topic-card" onclick="showTopic(\''.$topic[2].'\')" style="
      cursor: pointer;
      background: rgba(255,255,255,0.03);
      border: 1px solid rgba(0,255,255,0.2);
      color: white;
      transition: transform 0.3s ease;
      backdrop-filter: blur(10px);">
      <div style="font-size: 2rem;">'.$topic[0].'</div>
      <h5 class="mt-3 mb-1 text-info">'.$topic[1].'</h5>
    </div>
  </div>';
}
?>
</div>
</div>

<!-- 🔄 TOPIC QUESTION WRAPPER -->
<div class="container mt-5" id="faqContainer">
<?php
function renderFaqSet($id, $title, $faqs) {
  echo '<div class="faq-section" id="'.$id.'" style="display:none;">';
  echo '<h4 class="text-info mb-4">'.$title.'</h4>';
  foreach ($faqs as $i => $q) {
    echo '
    <div class="accordion mb-4 rounded-4" style="
      background: rgba(255,255,255,0.03);
      border: 1px solid rgba(0,255,255,0.2);
      backdrop-filter: blur(10px);">
      <div class="accordion-item bg-transparent border-0">
        <h2 class="accordion-header" id="heading_'.$id.'_'.$i.'">
          <button class="accordion-button collapsed" style="color: white; background: transparent;" type="button" data-bs-toggle="collapse" data-bs-target="#collapse_'.$id.'_'.$i.'" aria-expanded="false">
            '.$q[0].'
          </button>
        </h2>
        <div id="collapse_'.$id.'_'.$i.'" class="accordion-collapse collapse" data-bs-parent="#faq_'.$id.'">
          <div class="accordion-body text-white">'.$q[1].'</div>
        </div>
      </div>
    </div>';
  }
  echo '</div>';
}

renderFaqSet("understanding", "🧠 Understanding AI Tools", [
  ["What are AI tools?", "AI tools are applications powered by artificial intelligence to solve problems or automate tasks."],
  ["Do I need coding knowledge to use AI tools?", "Most tools are beginner-friendly with no-code interfaces."],
  ["How do I pick the right AI tool?", "Use our filters by category, task, or rating."],
  ["Are AI tools free?", "Many have free plans, but advanced features often need subscriptions."],
  ["Is my data safe with these tools?", "Always check the tool’s privacy policy before using it."],
  ["Can I integrate AI tools into my website?", "Yes, tools with APIs or widgets can be integrated."],
  ["What if a tool doesn’t work?", "Try refreshing or switching browsers, then report via Contact page."]
]);

renderFaqSet("books", "📚 Choosing the Right Book", [
  ["Which book is best for a beginner?", "Check our 'AI for Beginners' section for friendly introductions."],
  ["Do you list only English books?", "Yes for now, but regional language versions may be added later."],
  ["Are the books free?", "Most are paid. Some links lead to free PDFs or open-access resources."],
  ["What’s the difference between ML and DL books?", "ML covers broader concepts; DL dives into neural networks."],
  ["Can I suggest a missing book?", "Yes! Use the Suggest form to add it."],
  ["Do you have Python-focused AI books?", "Yes, check the Python or Code AI categories."],
  ["Are there books with hands-on projects?", "Absolutely. Look for titles with 'Hands-On' or 'Projects' in the name."]
]);

renderFaqSet("links", "🔗 Broken Links or Errors", [
  ["What if a book/tool link doesn’t work?", "Let us know via Contact. We'll fix it asap."],
  ["Can I help correct content?", "Yes! Use the Feedback form with corrected info."],
  ["Why do some pages say '404 Not Found'?", "That tool/book might’ve been removed or renamed."],
  ["The tool name is wrong. What to do?", "Report it via the Suggest form with the correct name."],
  ["Can you add alternate links for books?", "We’re working on multiple sources per book soon."],
  ["Why does an image not load?", "May be due to expired links. We'll re-upload or replace it."],
  ["How quickly do you fix issues?", "Usually within 24–48 hours."]
]);

renderFaqSet("mobile", "📱 Mobile Compatibility", [
  ["Is the site fully mobile-friendly?", "Yes! All pages adapt to mobile, tablet, and desktop."],
  ["Some tools don’t open on my phone?", "Use Chrome or Firefox. Some tools aren’t mobile-supported."],
  ["Is dark mode enabled on mobile?", "Yes. Your theme works on all screen sizes."],
  ["Can I save tools as bookmarks?", "Absolutely. Long press the tool title > 'Add to bookmarks'."],
  ["Why does the layout break on some phones?", "Try clearing cache. Let us know the device name."],
  ["Can I download tools for offline?", "No, they’re web-based. But book PDFs can be downloaded."],
  ["Do I need an app?", "No app needed. Use browser for full features."]
]);

renderFaqSet("suggest", "📤 Suggesting Tools/Books", [
  ["How can I suggest a new tool?", "Use the Suggest Tool form with basic info and logo."],
  ["Can I add a book I liked?", "Yes, as long as it's AI-related and helpful."],
  ["What details should I include?", "Name, website, description, and category help us verify it."],
  ["How soon will it be live?", "Usually 2–4 days after approval."],
  ["Can I suggest via email?", "We prefer form submissions to track entries better."],
  ["Is there a limit to suggestions?", "Suggest as many as you like!"],
  ["Will my name be shown?", "No. Suggestions are anonymous unless requested."]
]);

renderFaqSet("features", "🛠️ Website Features & Feedback", [
  ["What makes this site unique?", "It combines AI tools, books, reviews, and community suggestions all in one place."],
  ["Can I leave feedback?", "Yes! We welcome feedback via the Feedback form."],
  ["Do you have a rating system?", "Yes, tools and books have user ratings for easier comparison."],
  ["Will you add login or user profiles?", "Yes, those features are planned in future updates."],
  ["Can I share tool/book pages?", "Yes, every page includes a share button or copyable link."],
  ["Do you plan video reviews?", "Yes, short video tutorials and reviews are coming soon."],
  ["Can I request new website features?", "Absolutely. Use the feedback form and describe your idea."]
]);
?>
</div>

<!-- ✅ SCRIPT TO SHOW SELECTED TOPIC ONLY -->
<script>
  function showTopic(id) {
    document.querySelectorAll('.faq-section').forEach(section => {
      section.style.display = 'none';
    });
    const active = document.getElementById(id);
    if (active) {
      active.style.display = 'block';
      active.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
  }
</script>

<!-- ✅ Optional Custom Styles -->
<style>
  .faq-section > h4 {
    color: #0ff;
    font-family: 'Orbitron', sans-serif;
    font-size: 1.4rem;
    text-align: center;
    margin-bottom: 2rem;
  }
  .accordion {
    background: transparent;
    border: none;
    box-shadow: none;
    padding: 0 10px;
  }
  .accordion-item {
    margin-bottom: 12px;
    border: none;
    background: transparent;
  }
  .accordion-button {
    background: transparent !important;
    color: #00ffff !important;
    font-family: 'Poppins', sans-serif;
    font-size: 1.05rem;
    font-weight: 600;
    padding: 12px 16px;
    border: none !important;
    box-shadow: none !important;
    outline: none !important;
    border-radius: 10px;
    transition: all 0.3s ease;
  }
  .accordion-button:not(.collapsed) {
    color: #ffffff !important;
    background: transparent !important;
  }
  .accordion-button::after {
    filter: invert(1);
    background-image: none;
  }
  .accordion-body {
    font-family: 'Segoe UI', sans-serif;
    font-size: 0.96rem;
    color: #ccc;
    padding: 16px 20px;
    background: transparent;
    border-left: 2px solid #0ff;
    margin-left: 15px;
    border-radius: 0 0 10px 10px;
  }
  .accordion-collapse {
    transition: all 0.3s ease;
  }
  .topic-card {
    min-height: 250px;
    padding: 30px 20px;
    display: flex;
    flex-direction: column;
    justify-content: center;
    border-radius: 16px;
    transition: transform 0.3s ease;
    margin-bottom: 30px;
  }
  .topic-card:hover {
    transform: scale(1.04);
    box-shadow: 0 0 12px rgba(0, 255, 255, 0.3);
    border-color: #0ff;
  }
  @media (max-width: 576px) {
    .accordion-button {
      font-size: 1rem;
      padding: 10px 14px;
    }
    .accordion-body {
      padding: 12px 16px;
    }
  }
</style>

<?php include 'footer.php'; ?>
