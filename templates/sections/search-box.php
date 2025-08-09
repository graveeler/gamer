<!-- ==============================
Popup Search Box
============================== -->
<div class="popup-search-box">
  <button class="searchClose"><i class="fal fa-times"></i></button>
  <form action="<?= url('/search') ?>">
    <input id="search-field" type="text" class="border-theme" placeholder="What are you looking for" name="q">
    <button type="submit"><i class="fal fa-search"></i></button>
  </form>
</div>