<?php

$stagesData = $pdo->query("SELECT * FROM stages ORDER BY id")->fetchAll();

foreach ($stagesData as &$stage) {
  $stage['enemies'] = json_decode($stage['enemies'], true) ?? [];
}
unset($stage);

$completedStages = $pdo->query("SELECT * FROM user_stages WHERE user_id = " . $_SESSION['user_id'])->fetchAll();

if (isset($_POST["complete_stage"])) {
  $stageId = $_POST["stage_id"];
  $userId = $_SESSION['user_id'];

  $stmt = $pdo->prepare("INSERT INTO user_stages (user_id, stage_id) VALUES (?, ?)");
  $stmt->execute([$userId, $stageId]);

  ob_clean(); // 👈 чистим вывод (если уже начался)
  header("Location: ?page=home#stages");
  exit();

}
?>

<section class="stages" id="stages">
  <div class="stages-inner">
    <div class="stages-header">
      <p class="stages-label">Путешествие сквозь Лордран</p>
      <h2 class="stages-heading">Этапы пути</h2>
      <div class="stages-line"></div>
    </div>

    <div class="stages-grid" id="stages-grid"></div>

    <div class="stages-progress" id="stages-progress">
      <div class="stages-progress__line"></div>
      <div class="stages-progress__pips" id="stages-progress-pips"></div>
      <div class="stages-progress__line"></div>
      <p class="stages-progress__count" id="stages-progress-count"></p>
    </div>
  </div>
</section>

<!-- Stage Detail Modal -->
<div class="stage-modal" id="stage-modal" aria-hidden="true">
  <div class="stage-modal__dialog" id="stage-modal-dialog" role="dialog" aria-modal="true">
    <!-- filled by JS -->
  </div>
</div>


<script>

  const STAGES_DATA = <?= json_encode($stagesData, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;

  const STATUS_LABELS = {
    locked: 'ЗАКРЫТО',
    current: 'ТЕКУЩЕЕ',
    completed: 'ПРОЙДЕНО',
  };

  let stages = [];
  const COMPLETED_STAGES = <?= json_encode($completedStages) ?>;
  let selectedStageId = null;
  const completedIds = COMPLETED_STAGES.map(s => Number(s.stage_id));


  function initStages() {
    const grid = document.getElementById('stages-grid');
    if (!grid) return;

    stages = loadStages();
    renderStages();
  }

  console.log('COMPLETED_STAGES:', COMPLETED_STAGES);

  function loadStages() {
    const maxCompletedId = completedIds.length ? Math.max(...completedIds) : 0;

    return STAGES_DATA.map((s) => {
      const id = Number(s.id);

      let status = 'locked';

      if (completedIds.includes(id)) {
        status = 'completed';
      }
      else if (id === maxCompletedId + 1) {
        status = 'current';
      }

      return {
        ...s,
        status
      };
    });
  }

  function renderDifficultyPips(count) {
    return Array.from(
      { length: 5 },
      (_, i) => `<span class="difficulty-pip${i < count ? ' difficulty-pip--filled' : ''}"></span>`,
    ).join('');
  }

  function renderStageCard(stage, index) {
    const isLocked = stage.status === 'locked';
    const isCurrent = stage.status === 'current';
    const isCompleted = stage.status === 'completed';

    let extraContent = '';
    if (!isLocked) {
      extraContent += `<p class="stage-card__desc">${stage.description}</p>`;
    }
    if (isCurrent) {
      extraContent += `
      <div class="stage-card__hint">
        <div class="stage-card__hint-line"></div>
        <span class="stage-card__hint-text">&#9656; НАЖМИ ДЛЯ ДЕТАЛЕЙ</span>
      </div>`;
    }
    if (isCompleted) {
      extraContent += `
      <div class="stage-card__souls">
        <span class="stage-card__souls-icon"></span>
        <span class="stage-card__souls-text">${stage.souls.toLocaleString('ru-RU')} ДУШ</span>
      </div>`;
    }

    return `
    <article
      class="stage-card stage-card--${stage.status}"
      data-id="${stage.id}"
      style="transition-delay: ${index * 0.1}s"
      ${!isLocked ? 'tabindex="0" role="button"' : ''}
    >
      <div class="stage-card__bg" style="background-image: ${stage.image}"></div>
      <div class="stage-card__overlay stage-${stage.id}"></div>
      ${isLocked
        ? `
        <div class="stage-card__lock">
          <svg width="40" height="48" viewBox="0 0 40 48" fill="none" aria-hidden="true">
            <rect x="6" y="18" width="28" height="26" rx="2" stroke="currentColor" stroke-width="2" fill="rgba(0,0,0,0.5)"/>
            <path d="M12 18V14C12 8.48 15.58 4 20 4C24.42 4 28 8.48 28 14V18" stroke="currentColor" stroke-width="2"/>
            <circle cx="20" cy="30" r="3" fill="currentColor"/>
            <rect x="19" y="30" width="2" height="6" rx="1" fill="currentColor"/>
          </svg>
        </div>`
        : ''
      }
      ${!isLocked ? '<div class="stage-card__hover-glow"></div>' : ''}
      <span class="stage-card__number">${String(index + 1).padStart(2, '0')}</span>
      <span class="stage-card__status stage-card__status--${stage.status}">${STATUS_LABELS[stage.status]}</span>
      <div class="stage-card__content">
        <p class="stage-card__subtitle">${stage.subtitle}</p>
        <h3 class="stage-card__name">${stage.name}</h3>
        <div class="difficulty-pips">${renderDifficultyPips(stage.difficulty)}</div>
        ${extraContent}
      </div>
    </article>`;
  }

  function renderStages() {
    const grid = document.getElementById('stages-grid');
    const pips = document.getElementById('stages-progress-pips');
    const count = document.getElementById('stages-progress-count');

    grid.innerHTML = stages.map(renderStageCard).join('');

    const completed = stages.filter((s) => s.status === 'completed').length;
    pips.innerHTML = stages
      .map((s) => {
        const cls =
          s.status === 'completed' ? 'completed' : s.status === 'current' ? 'current' : 'locked';
        return `<span class="stages-progress__pip stages-progress__pip--${cls}"></span>`;
      })
      .join('');

    count.textContent = `${completed}/${stages.length} ПРОЙДЕНО`;

    grid.querySelectorAll('.stage-card:not(.stage-card--locked)').forEach((card) => {
      card.addEventListener('click', () => openStageModal(Number(card.dataset.id)));
      card.addEventListener('keydown', (e) => {
        if (e.key === 'Enter' || e.key === ' ') {
          e.preventDefault();
          openStageModal(Number(card.dataset.id));
        }
      });
    });
  }

  function openStageModal(id) {
    const stage = stages.find((s) => s.id === id);
    if (!stage || stage.status === 'locked') return;

    selectedStageId = id;
    const modal = document.getElementById('stage-modal');
    const dialog = document.getElementById('stage-modal-dialog');

    dialog.innerHTML = `
    <div class="stage-modal__header">
      <div class="stage-modal__header-bg" style="background-image: ${stage.image}"></div>
      <div class="stage-modal__header-overlay"></div>
      <button class="stage-modal__close" id="stage-modal-close" aria-label="Закрыть">&#10005;</button>
      <div class="stage-modal__header-content">
        <p class="stage-modal__header-subtitle">${stage.subtitle}</p>
        <h2 class="stage-modal__header-title">${stage.name}</h2>
      </div>
    </div>
    <div class="stage-modal__body">
      <div>
        <p class="stage-modal__lore">${stage.lore}</p>
        <p class="stage-modal__desc">${stage.description}</p>
        <div class="stage-modal__block">
          <p class="stage-modal__block-title">ЗАДАНИЕ</p>
          <p class="stage-modal__objective">${stage.objective}</p>
        </div>
      </div>
      <div>
        <div class="stage-modal__block">
          <p class="stage-modal__block-title">СЛОЖНОСТЬ</p>
          <div class="difficulty-pips">${renderDifficultyPips(stage.difficulty)}</div>
        </div>
        <div class="stage-modal__block">
          <p class="stage-modal__block-title">ВРАГИ</p>
          <ul class="stage-modal__enemies">
            ${stage.enemies.map((e) => `<li class="stage-modal__enemy">${e}</li>`).join('')}
          </ul>
        </div>
        <div class="stage-modal__boss">
          <p class="stage-modal__block-title">СТРАЖ ЛОКАЦИИ</p>
          <p class="stage-modal__boss-name">${stage.boss}</p>
          <p class="stage-modal__boss-desc">${stage.bossDesc}</p>
        </div>
        <div class="stage-modal__footer">
          <div>
            <p class="stage-modal__reward-label">НАГРАДА</p>
            <p class="stage-modal__reward-value">${stage.souls.toLocaleString('ru-RU')} Душ</p>
          </div>
          ${stage.status === 'current'
        ? `
            <form method="post">
              <input type="hidden" name="stage_id" value="${stage.id}">
              <button name='complete_stage' type='submit' class="stage-modal__complete" id="stage-complete-btn">ЗАВЕРШИТЬ ЭТАП</button>
            </form>
          `
        : stage.status === 'completed'
          ? `
            <span class="stage-modal__done">&#10003; ПРОЙДЕНО</span>
          `
          : ''
      }
        </div>
      </div>
    </div>`;

    modal.classList.add('open');
    modal.setAttribute('aria-hidden', 'false');
    document.body.style.overflow = 'hidden';

    document.getElementById('stage-modal-close')?.addEventListener('click', closeStageModal);
    document
      .getElementById('stage-modal-dialog')
      ?.addEventListener('click', (e) => e.stopPropagation());
    document.getElementById('stage-modal')?.addEventListener('click', closeStageModal);
  }

  function closeStageModal() {
    const modal = document.getElementById('stage-modal');
    modal.classList.remove('open');
    modal.setAttribute('aria-hidden', 'true');
    document.body.style.overflow = '';
    selectedStageId = null;
  }

  document.addEventListener('DOMContentLoaded', () => {
    initStages();
  });


</script>