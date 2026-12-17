(function () {
  // ------------------ UTILS (Enhanced) ------------------
  if (!window.CSS || typeof CSS.escape !== 'function') {
    window.CSS = window.CSS || {};
    CSS.escape = s => String(s).replace(/"/g, '\\"');
  }
  const byName = n => document.querySelector(`[name="${CSS.escape(n)}"]`);
  const ENSURE_ROWS = {
    previous_experience: '#addExperience',
    education_detail: '#addEducation',
    projects: '#addProject',
    language_known: '#addLanguage'
  };
  // UPGRADE: Levenshtein distance for fuzzy matching
  function levenshtein(a, b) {
    const matrix = [];
    for (let i = 0; i <= b.length; i++) {
      matrix[i] = [i];
    }
    for (let j = 0; j <= a.length; j++) {
      matrix[0][j] = j;
    }
    for (let i = 1; i <= b.length; i++) {
      for (let j = 1; j <= a.length; j++) {
        if (b.charAt(i - 1) === a.charAt(j - 1)) {
          matrix[i][j] = matrix[i - 1][j - 1];
        } else {
          matrix[i][j] = Math.min(
            matrix[i - 1][j - 1] + 1,
            matrix[i][j - 1] + 1,
            matrix[i - 1][j] + 1
          );
        }
      }
    }
    return matrix[b.length][a.length];
  }
  function fuzzyMatch(str, keywords, threshold = 0.8) {
    const clean = str.toLowerCase().replace(/[^a-z\s]/g, ' ');
    return keywords.some(k => {
      const dist = levenshtein(clean, k.toLowerCase());
      return dist / Math.max(clean.length, k.length) < (1 - threshold);
    });
  }
  function setByName(name, value) {
    if (!value) return;
    const el = byName(name);
    if (!el) return;
    el.value = value;
    el.dispatchEvent(new Event('input', { bubbles: true }));
    el.dispatchEvent(new Event('change', { bubbles: true }));
  }
  // ---------------- SMART DATE PARSER (Expanded) ----------------
  function smartParseDate(str, isStart = true) {
    if (!str) return "";
    str = str
      .replace(/[–—]/g, "-")
      .replace(/\s+to\s+/i, "-")
      .replace(/last\s+(year|month)/i, (m, unit) => {
        const now = new Date();
        if (unit.toLowerCase().includes('year')) now.setFullYear(now.getFullYear() - 1);
        else now.setMonth(now.getMonth() - 1);
        return now.toISOString().split("T")[0];
      })
      .trim();
    // Handle "Present" or "Current"
    if (/present|current/i.test(str)) {
      const now = new Date();
      return now.toISOString().split("T")[0];
    }
    // UPGRADE: Multilingual month map
    const monthMap = {
      jan: 1, january: 1, janv: 1, enero: 1,
      feb: 2, february: 2, fevr: 2, febrero: 2,
      mar: 3, march: 3, mars: 3, marzo: 3,
      apr: 4, april: 4, avr: 4, abril: 4,
      may: 5, mai: 5, mayo: 5,
      jun: 6, june: 6, juin: 6, junio: 6,
      jul: 7, july: 7, juil: 7, julio: 7,
      aug: 8, august: 8, aout: 8, agosto: 8,
      sep: 9, sept: 9, september: 9, sept: 9, septiembre: 9,
      oct: 10, october: 10, oct: 10, octubre: 10,
      nov: 11, november: 11, nov: 11, noviembre: 11,
      dec: 12, december: 12, dec: 12, diciembre: 12
    };
    // --- 1️⃣ MMM YYYY or Month YYYY ---
    const m1 = str.match(/([A-Za-z]{3,9})\s+(\d{4})/i);
    if (m1) {
      const month = monthMap[m1[1].toLowerCase()] || 1;
      const year = +m1[2];
      return `${year}-${String(month).padStart(2, "0")}-01`;
    }
    // --- 2️⃣ Numeric month-year like 10/2020 or 2020/10 ---
    const m2 = str.match(/(\d{1,2})[\/\-\s](\d{4})/);
    if (m2) {
      let month = +m2[1], year = +m2[2];
      if (month > 12) [month, year] = [year, month]; // Handle YYYY/MM
      return `${year}-${String(month).padStart(2, "0")}-01`;
    }
    // --- 3️⃣ Year only ---
    const m3 = str.match(/\b(19|20)\d{2}\b/);
    if (m3) {
      const year = +m3[0];
      return `${year}-${isStart ? "01" : "12"}-01`;
    }
    // UPGRADE: Fallback to approximate from context
    const approxYear = str.match(/\d{2,4}/);
    if (approxYear) {
      let year = +approxYear[0];
      if (year < 100) year += 2000; // Assume 20xx for 2-digit
      return `${year}-01-01`;
    }
    return "";
  }
  function normalizeDateRange(fromRaw, toRaw) {
    const from = smartParseDate(fromRaw, true);
    const to = smartParseDate(toRaw, false);
    return { from, to };
  }
  function ensureRows(prefix, targetCount, firstField) {
    const existing = document.querySelectorAll(
      `[name^="${prefix}["][name$="[${firstField}]"]`
    ).length;
    const need = Math.max(0, targetCount - existing);
    if (!need) return;
    const addBtnSel = ENSURE_ROWS[prefix];
    const addBtn = addBtnSel ? document.querySelector(addBtnSel) : null;
    if (!addBtn) return;
    for (let i = 0; i < need; i++) addBtn.click();
  }
  // ---------------- PROFESSIONAL DETAILS EXTRACTION (Enhanced) ----------------
  // UPGRADE: Expanded regex for more patterns
  const DEGREE_REGEX = /\b(B\.?Tech|M\.?Tech|MBA|MCA|BCA|B\.?E\.?|M\.?E\.?|BSc|MSc|B\.?Com|M\.?Com|BBA|BA|MA|Ph\.?D|Diploma|High School|Intermediate|BS|MS|BA|BS\.?c|MS\.?c|B\.?A\.?|M\.?A\.?|Associate|Bachelor|Master|Doctorate)\b/i;
  const YEAR_REGEX = /\b(19|20)\d{2}\b/;
  const EXPERIENCE_REGEX = /\b(\d{1,2}\+?\s*(years?|yrs?|yrs\.?|annos?)|fresher|0-1\s*year)\b/i;
  const NOTICE_REGEX = /\b(immediate|15\s*days?|30\s*days?|60\s*days?|1-2\s*months?|negotiable|ntc)\b/i;
  const EMPLOYMENT_STATUS_REGEX = /\b(employed|unemployed|fresher|available|open\s*to\s*work)\b/i;
  const SALARY_REGEX = /(?:₹|Rs\.?|INR|\$|€|£)\s?([\d,\.]+(?:\s*(?:LPA|k|thousand|lakhs?))?)/i;
  const ROLE_HINTS = /\b(developer|designer|analyst|manager|engineer|consultant|sales|executive|marketer|tester|trainer|architect|qa|devops|data\s*sci|product|hr|finance)\b/i;
  function extractProfessionalDetails(text, experienceArray = [], educationArray = []) {
    const lines = text.split('\n').map(l => l.trim()).filter(Boolean).slice(0, 100).join(' ');
   
    const degreeMatch = text.match(DEGREE_REGEX);
    const yearMatch = text.match(YEAR_REGEX);
    const expMatch = text.match(EXPERIENCE_REGEX);
    const noticeMatch = text.match(NOTICE_REGEX);
    const empStatusMatch = text.match(EMPLOYMENT_STATUS_REGEX);
    const salaryMatch = text.match(SALARY_REGEX);
    const roleMatch = text.match(ROLE_HINTS);
    const uniMatch = text.match(/(?:University|Institute|College|School|Academy)\s+([A-Za-z0-9&\-\s]+)/i);
    const specializationMatch = text.match(/(?:Specialization|Stream|Major|in|Field\s*of)\s+([A-Za-z\s]+)/i);
    let currentCompany = experienceArray[0]?.company_name || '';
    let currentJobTitle = experienceArray[0]?.designation || '';
    let schoolName = educationArray[0]?.school || '';
    let courseName = educationArray[0]?.course_name || '';
    let stream = educationArray[0]?.details || '';
    let passingYear = educationArray[0]?.passing_year || '';
    // UPGRADE: Infer salary/notice from context if partial
    let inferredSalary = salaryMatch ? salaryMatch[1] : '';
    let inferredNotice = noticeMatch ? noticeMatch[0].toLowerCase().replace(/\s+/g, '_') : '';
    // UPGRADE: Extract current city from address patterns
    const cityMatch = text.match(/(?:City|Location|Current City):\s*([A-Za-z\s]+)/i) || text.match(/,\s*([A-Za-z\s]+),\s*India/i);
    const currentCity = cityMatch ? cityMatch[1].trim() : '';
    return {
      highest_qualification: courseName || degreeMatch?.[0] || '',
      graduation_year: passingYear || yearMatch?.[0] || '',
      university: schoolName || (uniMatch ? uniMatch[1].trim() : ''),
      specialization: stream || (specializationMatch ? specializationMatch[1].trim() : ''),
      work_experience: expMatch ? expMatch[0] : '',
      current_job_title: currentJobTitle || roleMatch?.[0] || '',
      current_company: currentCompany,
      preferred_job_roles: roleMatch ? roleMatch[0] : '',
      preferred_industry: '', // UPGRADE: Infer from skills if added
      preferred_locations: '',
      employment_status: empStatusMatch ? empStatusMatch[0].toLowerCase() : 'fresher',
      notice_period: inferredNotice,
      current_salary: inferredSalary,
      current_city: currentCity // UPGRADE: Extract from address patterns if needed
    };
  }
  // ---------------- Fill Professional Form (Unchanged, but robust) ----------------
  function fillProfessionalFields(pro) {
    if (!pro) return;
    setByName('highest_qualification', pro.highest_qualification);
    setByName('graduation_year', pro.graduation_year);
    setByName('university', pro.university);
    setByName('specialization', pro.specialization);
    setByName('work_experience', pro.work_experience);
    setByName('current_job_title', pro.current_job_title);
    setByName('preferred_job_roles', pro.preferred_job_roles);
    setByName('preferred_industry', pro.preferred_industry);
    setByName('preferred_locations', pro.preferred_locations);
    setByName('current_salary', pro.current_salary);
    setByName('current_city', pro.current_city);
    setByName('current_company', pro.current_company);
    const empSelect = document.getElementById('employment_status');
    if (empSelect && pro.employment_status) {
      empSelect.value = pro.employment_status;
      empSelect.dispatchEvent(new Event('change', { bubbles: true }));
    }
    const noticeSelect = document.getElementById('notice_period');
    if (noticeSelect && pro.notice_period) {
      noticeSelect.value = pro.notice_period;
      noticeSelect.dispatchEvent(new Event('change', { bubbles: true }));
    }
  }
  function fillArray(prefix, rows, fields) {
    if (!Array.isArray(rows) || rows.length === 0) return;
    ensureRows(prefix, rows.length, fields[0]);
    fields.forEach(field => {
      const els = document.querySelectorAll(
        `[name^="${prefix}["][name$="[${field}]"]`
      );
      const count = Math.min(els.length, rows.length);
      for (let i = 0; i < count; i++) {
        const v = rows[i]?.[field];
        if (v != null) {
          els[i].value = v;
          els[i].dispatchEvent(new Event('input', { bubbles: true }));
          els[i].dispatchEvent(new Event('change', { bubbles: true }));
        }
      }
    });
  }
  function fillSelect2Skills(skills) {
    const $sel = window.jQuery ? jQuery('#key_skills') : null;
    if (!$sel || !$sel.length) return;
    $sel.empty();
    (skills || []).forEach(s => $sel.append(new Option(s, s, true, true)));
    $sel.val(skills || []).trigger('change');
  }
  function fillSelect2Hobbies(hobbies) {
    const $sel = window.jQuery ? jQuery('#hobbies') : null;
    if (!$sel || !$sel.length) return;
    $sel.empty();
    (hobbies || []).forEach(h => {
      const option = new Option(h, h, true, true);
      $sel.append(option);
    });
    $sel.val(hobbies || []).trigger('change.select2');
  }
  // ------------------ NORMALIZE (Enhanced) ------------------
  function normalize(raw) {
    let t = String(raw || '')
      .replace(/\r/g, '\n')
      .replace(/\u00a0/g, ' ')
      .replace(/[ \t]+/g, ' ')
      .replace(/\n[ \t]+/g, '\n')
      .replace(/[•▪◦●]/g, '•')
      .replace(/[–—]/g, '-')
      .replace(/\n{3,}/g, '\n\n')
      .replace(/ {2,}/g, ' '); // UPGRADE: Extra spacing cleanup
    const half = Math.floor(t.length / 2);
    if (t.slice(0, half) === t.slice(half)) t = t.slice(0, half);
    return t;
  }
  // ------------------ SECTION DETECTION (Scalable) ------------------
  // UPGRADE: Configurable with fuzzy matching and scoring - Expanded keywords
  const SECTION_CONFIG = {
  introduction: [
    // Core
    "summary", "professional summary", "profile summary", "profile overview",
    "about", "about me", "about myself", "career objective", "objective",
    "personal profile", "career overview", "introduction", "professional profile",
    "bio", "overview", "snapshot", "executive summary", "profile", "profile overview",
     "summary of experience",

    // Extras
    "career summary", "career statement", "professional statement", "personal statement",
    "goal", "career goal", "highlights", "career highlights", "personal overview",
    "objective statement", "summary of qualifications", "background summary",
    "resume summary", "intro", "introduction statement", "professional intro",
    "executive overview", "career synopsis", "career outline"
  ],

  experience: [
    // Core
    "experience", "professional experience", "work experience", "employment history",
    "career history", "experience summary", "work summary", "employment details",
    "roles and responsibilities", "career", "job history", "professional background",
    "exp", "work exp", "job exp", "career path", "career history", "experience history",

    // Extras
    "employment experience", "work profile", "career details", "project experience",
    "job experience", "employment summary", "work track record", "work achievements",
    "career milestones", "professional journey", "work background", "career timeline",
    "employment profile", "company experience", "work portfolio", "career trajectory",
    "internship experience", "training experience", "professional employment",
    "employment overview", "work engagements", "employment record"
  ],

  education: [
    // Core
    "education", "academic background", "academic qualifications", "educational background",
    "academic history", "qualifications", "degrees", "certifications", "education details",
    "academics", "edu", "studies", "academic background","educational qualification", "education qualification", "academic qualification",

    // Extras
    "education and training", "academic achievements", "educational history",
    "certifications and courses", "degrees and diplomas", "academic profile",
    "education summary", "academic record", "qualifications summary", "academic info",
    "education information", "educational qualifications", "academic portfolio",
    "courses and certifications", "training and education", "educational experience",
    "academic credentials", "educational profile", "scholarly background",
    "educational highlights", "university education", "academic accomplishments"
  ],

  projects: [
    // Core
    "projects", "key projects", "major projects", "notable projects",
    "project highlights", "personal projects", "selected projects",
    "project work", "case studies", "portfolio projects", "proj",
    "major projects", "projects handled",

    // Extras
    "professional projects", "academic projects", "capstone projects", "project experience",
    "client projects", "noteworthy projects", "significant projects",
    "portfolio", "assignments", "mini projects", "major project", "live projects",
    "key assignments", "featured projects", "work portfolio", "case study",
    "project list", "research projects", "innovation projects", "final year project",
    "internship project", "implementation projects", "demo projects"
  ],

  skills: [
    // Core
    "skills", "technical skills", "key skills", "core skills", "Technical Skills",
    "core competencies", "expertise", "strengths", "areas of expertise",
    "technologies", "technical expertise", "technical competencies", "skls",
    "core competencies", "key skills",

    // Extras
    "competencies", "skill set", "technical stack", "tech stack", "technology stack",
    "tools and technologies", "tools & technologies", "software skills",
    "professional skills", "domain expertise", "core strengths", "skill summary",
    "key strengths", "personal strengths", "professional expertise",
    "language proficiency", "it skills", "software proficiency", "technical summary",
    "proficiencies", "capabilities", "abilities", "technology expertise",
    "development skills", "platform skills", "frameworks & libraries",
    "knowledge areas", "professional competencies", "skill highlights",
    "expert areas", "programming languages", "tech proficiency"
  ],

  hobbies: [
    // Core
    "hobbies", "interests", "personal interests", "activities",
    "leisure activities", "personal activities", "extracurricular",
    "extracurricular activities", "what i like", "things i enjoy",
    "pastimes", "Hobbies", "interest", "interests",

    // Extras
    "outside interests", "free time activities", "personal pursuits",
    "other interests", "additional activities", "extracurricular involvement",
    "volunteer activities", "volunteering", "social activities",
    "non-professional interests", "creative interests", "fun activities",
    "co-curricular activities", "sports & hobbies", "personal passions",
    "hobby list", "personal engagements", "recreational activities"
  ]
};

 function normalizeHeaderText(line) {
  if (!line) return "";

  // ✅ Fix: merge spaced-out letters (e.g. "W O R K   E X P E R I E N C E" → "WORK EXPERIENCE")
  line = line.replace(/(\b[A-Z])(?:\s(?=[A-Z]))+/g, (match) => match.replace(/\s+/g, ""));

  // Existing cleanup
  return line
    .replace(/[^a-zA-Z0-9\s]/g, "")
    .replace(/\s+/g, " ")
    .trim();
}

  // UPGRADE: Scoring with fuzzy + position
 function detectHeader(line, lineIndex, totalLines) {
  let clean = normalizeHeaderText(line).toLowerCase();
  if (!clean || clean.length > 120) return null;

  // 🔧 Map common misspellings / variants
  const replacements = {
    "carrier objective": "career objective",
    "educational qualification": "education",
    "computer skills": "technical skills",
    "professional summary": "profile summary",
    "professional synopsis": "profile summary",
    "academic qualification": "education",
    "academic record": "education"
  };
  if (replacements[clean]) clean = replacements[clean];

  let bestScore = 0;
  let bestSection = null;

  for (const [section, keywords] of Object.entries(SECTION_CONFIG)) {
    let score = 0;
    for (const keyword of keywords) {
      const k = keyword.toLowerCase();
      if (clean.includes(k)) score += 70;                 // direct substring
      else if (fuzzyMatch(clean, [k], 0.65)) score += 40; // fuzzy match
    }
    if (lineIndex / totalLines < 0.3) score += 20;        // position bonus
    if (score > bestScore) {
      bestScore = score;
      bestSection = section;
    }
  }

  // ⬇ lowered threshold so short headers are caught
  return bestScore >= 20 ? bestSection : null;
}

  window.splitIntoSections = function(text) {
  // ------------------ INTERNAL DEBUG LOGGER ------------------
  let logBuffer = [];
  const saveLog = (type, msg) => {
    const ts = new Date().toISOString();
    const clean = typeof msg === "object" ? JSON.stringify(msg, null, 2) : msg;
    logBuffer.push(`[${ts}] [${type}] ${clean}`);
  };
  const flushToFile = (filename = "section_debug_log.txt") => {
    const blob = new Blob([logBuffer.join("\n")], { type: "text/plain" });
    const a = document.createElement("a");
    a.href = URL.createObjectURL(blob);
    a.download = filename;
    document.body.appendChild(a);
    a.click();
    document.body.removeChild(a);
  };
  // ------------------ SECTION SPLIT LOGIC ------------------
  saveLog("INFO", "🧩 Section Split Debug Started");
  const lines = text.split("\n").map(l => l.trim()).filter(Boolean);
  const totalLines = lines.length;
  const sections = { introduction: [], experience: [], education: [], projects: [], skills: [], hobbies: [] };
  let current = null;
  for (let i = 0; i < lines.length; i++) {
    const line = lines[i];
    const isLikelyHeader = line.length < 90 && /^[A-Za-z\s&0-9.,]+$/.test(line);
    const section = isLikelyHeader ? detectHeader(line, i, totalLines) : null;
    if (section) {
      saveLog("HEADER", `[${i}] → ${section.toUpperCase()} — "${line}"`);
      current = section;
      continue;
    }
    if (current === "skills" && /\b(languages?|address|contact|social|details|linkedin|github|hobbies|objective|summary|profile)\b/i.test(line)) {
      saveLog("STOP", `[${i}] Skill bleed stopped → "${line}"`);
      current = null;
      continue;
    }
    if (current) {
      sections[current].push(line);
      saveLog("ADD", `→ ${current.toUpperCase()}: ${line}`);
    } else {
      saveLog("UNC", `⚪ Unclassified: ${line}`);
    }
  }
  // Fallback assignment
  const allSectionLines = [
    ...sections.introduction, ...sections.experience, ...sections.education,
    ...sections.projects, ...sections.skills, ...sections.hobbies
  ];
  const unclassified = lines.filter(l => !allSectionLines.includes(l));
  if (unclassified.length > 0 && sections.introduction.length === 0) {
    saveLog("WARN", "⚠️ Fallback: assigning unclassified lines to introduction");
    sections.introduction = unclassified.slice(0, 10);
  }
  // Summary Table
  const summary = {
    Introduction: sections.introduction.length,
    Experience: sections.experience.length,
    Education: sections.education.length,
    Projects: sections.projects.length,
    Skills: sections.skills.length,
    Hobbies: sections.hobbies.length
  };
  saveLog("TABLE", summary);
  saveLog("INFO", "✅ Section Split Completed");
  flushToFile("section_debug_log.txt");
  // Return the parsed sections
  return {
    introduction: sections.introduction.join("\n"),
    experience: sections.experience.join("\n"),
    education: sections.education.join("\n"),
    projects: sections.projects.join("\n"),
    skills: sections.skills.join("\n"),
    hobbies: sections.hobbies.join("\n"),
  };
};
  // ------------------ PARSERS ------------------
  const DATE = `(?:(?:Jan|Feb|Mar|Apr|May|Jun|Jul|Aug|Sep|Oct|Nov|Dec)[a-z]*\\s+\\d{4}|\\d{2}\\/\\d{4}|\\d{4}|\\d{1,2}-\\d{4})`;
  const SEP = `\\s*(?:\\||\\-\\s|•\\s|,\\s)\\s*`;
  const EXP_LINE = new RegExp(`^(.*?)${SEP}(.*?)${SEP}(${DATE})\\s*[-–]\\s*(${DATE}|Present|present)$`, 'i');
  // UPGRADE: New pattern for numbered experience lines
  const NUM_EXP = /^\s*(\d+\.\s*)(.+?)\s*[-–]\s*(.+?)\s*\(([^)]+?)(?:\s*[-–]\s*Present)?\)/i;
 function parseExperience(block) {
  console.group('Experience Parse');
  const lines = (block || '').split('\n').slice(0, 100); // Increased limit for better coverage
  const jobs = [];
  let current = null;

  for (const raw of lines) {
    const line = raw.trim();
    if (!line) continue;

    // 🧩 1️⃣ Numbered pattern — e.g., "1. Company - Role (Jan 2021 - Present)"
    let m = line.match(NUM_EXP);
    if (m) {
      const rangeStr = m[4];
      const dateParts = rangeStr.split(/\s*[-–]\s*/);
      const range = normalizeDateRange(dateParts[0], dateParts[1] || 'Present');
      current = {
        company_name: m[2].trim(),
        designation: m[3].trim(),
        location: '',
        job_profile: '',
        start_date: range.from,
        end_date: range.to,
      };
      jobs.push(current);
      continue;
    }

    // 🧩 2️⃣ Default regex
    m = line.match(EXP_LINE);
    if (m) {
      const range = normalizeDateRange(m[3], m[4]);
      current = {
        company_name: m[2].trim(),
        designation: m[1].trim(),
        location: '',
        job_profile: '',
        start_date: range.from,
        end_date: range.to,
      };
      jobs.push(current);
      continue;
    }

    // 🧩 3️⃣ Generic split-based formats
    const parts = line.split(/[\|•,-]+/).map(s => s.trim()).filter(Boolean);
    if (parts.length >= 3) {
      const last = parts[parts.length - 1];
      const dm = last.match(new RegExp(`(${DATE})\\s*[-–]\\s*(${DATE}|Present|present)`, 'i'));
      if (dm) {
        const range = normalizeDateRange(dm[1], dm[2]);
        current = {
          company_name: parts[1] || '',
          designation: parts[0] || '',
          location: parts.length === 4 ? parts[2] : '',
          job_profile: '',
          start_date: range.from,
          end_date: range.to,
        };
        jobs.push(current);
        continue;
      }
    }

    // 🧩 4️⃣ Heuristic — detect “Role + Year”
    const titleDate = line.match(/(.+?)\s+((?:Jan|Feb|Mar|Apr|May|Jun|Jul|Aug|Sep|Oct|Nov|Dec)[a-z]*\s+\d{4}|\d{4})/i);
    if (titleDate && !current) {
      const tokens = titleDate[1].split(/\s+/);
      current = {
        designation: tokens.slice(0, -1).join(' '),
        company_name: tokens[tokens.length - 1],
        location: '',
        job_profile: '',
        start_date: smartParseDate(titleDate[2]),
        end_date: '',
      };
      jobs.push(current);
    }

    // 🧩 5️⃣ Bullet attachment
    if (current && /^\s*[-•*>\u2022]?\s*/.test(raw)) {
      const bulletMatch = raw.match(/^\s*[-•*>\u2022]?\s*(.*)$/);
      const content = bulletMatch ? bulletMatch[1].trim() : line;
      if (content) current.job_profile += (current.job_profile ? '\n' : '') + content;
    }
  }

  // 🔰 6️⃣ NEW PATTERN HANDLER: Advanced formats
  try {
    const lines = (block || '').split('\n').map(l => l.trim()).filter(Boolean);
    for (const line of lines) {
      if (!line || jobs.some(j => line.includes(j.company_name))) continue;

      // ✅ 7️⃣ Label style — “Company: XYZ | Role: Dev | Duration: 2021–2023”
      if (/company\s*[:\-]/i.test(line) && /role\s*[:\-]/i.test(line)) {
        const comp = (line.match(/company\s*[:\-]\s*([^|,]+)/i) || [])[1];
        const desig = (line.match(/role\s*[:\-]\s*([^|,]+)/i) || [])[1];
        const dateRange = (line.match(/\b(?:Jan|Feb|Mar|Apr|May|Jun|Jul|Aug|Sep|Oct|Nov|Dec)?\s*\d{4}[^|]*(?:Present|Current|\d{4})/i) || [])[0];
        const range = normalizeDateRange(...(dateRange?.split(/[-–to]+/).map(s => s.trim()) || []));
        jobs.push({ company_name: comp, designation: desig, start_date: range.from, end_date: range.to, location: '', job_profile: '' });
        continue;
      }

      // ✅ 8️⃣ Pipe format — “ABC Corp | Software Engineer | 2018–2022”
      if (/\|/.test(line) && /(20\d{2}|19\d{2}|present)/i.test(line)) {
        const parts = line.split('|').map(s => s.trim());
        if (parts.length >= 3) {
          const range = normalizeDateRange(parts[2].split(/[-–to]+/)[0], parts[2].split(/[-–to]+/)[1]);
          jobs.push({ company_name: parts[0], designation: parts[1], start_date: range.from, end_date: range.to, location: '', job_profile: '' });
        }
      }

      // ✅ 9️⃣ Dash format — “Company - Role (Date)”
      if (/[-–].*(\d{4}|present)/i.test(line)) {
        const [left, right] = line.split(/[-–]/).map(s => s.trim());
        const range = right.match(/(20\d{2}|present)/i) ? normalizeDateRange(...right.split(/[-–to]+/)) : { from: '', to: '' };
        jobs.push({ company_name: left, designation: '', start_date: range.from, end_date: range.to, location: '', job_profile: '' });
      }

      // ✅ 🔟 Inline colon format — “Employer: Google; Title: SDE; Period: 2018-2020”
      if (/employer|title|period/i.test(line)) {
        const comp = (line.match(/employer\s*[:\-]\s*([^;|]+)/i) || [])[1];
        const desig = (line.match(/title\s*[:\-]\s*([^;|]+)/i) || [])[1];
        const period = (line.match(/period\s*[:\-]\s*([^\n]+)/i) || [])[1];
        const range = period ? normalizeDateRange(...(period.split(/[-–to]+/).map(s => s.trim()))) : { from: '', to: '' };
        jobs.push({ company_name: comp, designation: desig, start_date: range.from, end_date: range.to, location: '', job_profile: '' });
      }

      // ✅ 11️⃣ Bracket date format — “Amazon (Jan 2019 – Present) - Sr Developer”
      if (/\(.*\d{4}.*\)/.test(line)) {
        const datePart = line.match(/\(([^)]+)\)/);
        const noDates = line.replace(/\(.*\)/, '');
        const parts = noDates.split(/[-–]/).map(p => p.trim());
        const range = datePart ? normalizeDateRange(...(datePart[1].split(/[-–to]+/).map(s => s.trim()))) : { from: '', to: '' };
        jobs.push({ company_name: parts[0], designation: parts[1] || '', start_date: range.from, end_date: range.to, location: '', job_profile: '' });
      }

      // ✅ 12️⃣ Comma-based — “Infosys, Software Engineer, Jan 2017 - Feb 2020”
      if (/,/.test(line) && /(20\d{2}|present)/i.test(line)) {
        const parts = line.split(',').map(s => s.trim());
        if (parts.length >= 3) {
          const range = normalizeDateRange(parts[2].split(/[-–to]+/)[0], parts[2].split(/[-–to]+/)[1]);
          jobs.push({ company_name: parts[0], designation: parts[1], start_date: range.from, end_date: range.to, location: '', job_profile: '' });
        }
      }

      // ✅ 13️⃣ “at” format — “Software Engineer at Google (2019–Present)”
      if (/ at /i.test(line) && /\d{4}/.test(line)) {
        const [rolePart, rest] = line.split(/ at /i);
        const [company, dateRange] = rest.split(/\(|\)/);
        const range = normalizeDateRange(...(dateRange?.split(/[-–to]+/).map(s => s.trim()) || []));
        jobs.push({ company_name: company?.trim(), designation: rolePart.trim(), start_date: range.from, end_date: range.to, location: '', job_profile: '' });
      }

      // ✅ 14️⃣ “Worked as” format
      if (/worked\s+as/i.test(line)) {
        const match = line.match(/worked\s+as\s+(.+?)\s+(at|for)\s+(.+?)(\s+\(|,|$)/i);
        if (match) {
          jobs.push({ company_name: match[3].trim(), designation: match[1].trim(), location: '', job_profile: '', start_date: '', end_date: '' });
        }
      }

      // ✅ 15️⃣ Slash-separated — “Company / Role / Jan 2020 - Dec 2023”
      if (/\//.test(line) && /(20\d{2}|present)/i.test(line)) {
        const parts = line.split('/').map(s => s.trim());
        if (parts.length >= 3) {
          const range = normalizeDateRange(parts[2].split(/[-–to]+/)[0], parts[2].split(/[-–to]+/)[1]);
          jobs.push({ company_name: parts[0], designation: parts[1], start_date: range.from, end_date: range.to, location: '', job_profile: '' });
        }
      }

      // ✅ 16️⃣ “Position: X in Y” format
      if (/position\s*[:\-]\s*/i.test(line) && /\s+in\s+/i.test(line)) {
        const match = line.match(/position\s*[:\-]\s*(.+?)\s+in\s+(.+)/i);
        if (match) {
          jobs.push({ designation: match[1].trim(), company_name: match[2].trim(), start_date: '', end_date: '', location: '', job_profile: '' });
        }
      }

      // ✅ 17️⃣ Role with location — “Company | Role | Location | 2020–2022”
      if (/\|/.test(line) && /(20\d{2}|present)/i.test(line)) {
        const parts = line.split('|').map(p => p.trim());
        if (parts.length >= 4) {
          const range = normalizeDateRange(parts[3].split(/[-–to]+/)[0], parts[3].split(/[-–to]+/)[1]);
          jobs.push({ company_name: parts[0], designation: parts[1], location: parts[2], start_date: range.from, end_date: range.to, job_profile: '' });
        }
      }

      // ✅ 18️⃣ Star-separated — “* Company * Role * 2021–Present”
      if (/\*/.test(line) && /(20\d{2}|present)/i.test(line)) {
        const parts = line.split('*').map(s => s.trim()).filter(Boolean);
        if (parts.length >= 3) {
          const range = normalizeDateRange(parts[2].split(/[-–to]+/)[0], parts[2].split(/[-–to]+/)[1]);
          jobs.push({ company_name: parts[0], designation: parts[1], start_date: range.from, end_date: range.to, location: '', job_profile: '' });
        }
      }

      // ✅ 19️⃣ Parenthesis-only years — “Company (2018–2020)”
      if (/\(\d{4}/.test(line)) {
        const parts = line.replace(/[()]/g, '').split(/[-–]/);
        const range = normalizeDateRange(parts[0], parts[1]);
        jobs.push({ company_name: line.replace(/\(.*\)/, '').trim(), designation: '', start_date: range.from, end_date: range.to, location: '', job_profile: '' });
      }

      // ✅ 20️⃣ Abbreviated months — “Jan’19 – Dec’20”
      if (/[A-Za-z]{3}['’]?\d{2}/.test(line)) {
        const dateMatch = line.match(/[A-Za-z]{3}['’]?\d{2}\s*[-–]\s*[A-Za-z]{3}['’]?\d{2}/);
        if (dateMatch) {
          const range = normalizeDateRange(...dateMatch[0].split(/[-–]/).map(s => s.trim()));
          jobs.push({ company_name: '', designation: '', start_date: range.from, end_date: range.to, location: '', job_profile: '' });
        }
      }
    }
  } catch (err) {
    console.warn('⚠️ Extended pattern handler failed:', err);
  }

  console.groupEnd();
  return jobs.slice(0, 15); // Slightly increased cap
}

  const EDU_DEGREE_RE = new RegExp(
    [
      // bachelors
      '\\b(b\\.?tech|btech|b\\.?e\\.?|be|bsc|b\\.sc|bcom|b\\.com|ba|b\\.a|bca|b\\.c\\.a|bs|bs\\.c)\\b',
      // masters
      '\\b(m\\.?tech|mtech|m\\.?e\\.?|me|msc|m\\.sc|mcom|m\\.com|ma|m\\.a|mca|m\\.c\\.a|mba|ms|ms\\.c)\\b',
      // schools & general
      '\\b(high\\s*school|secondary|senior\\s*secondary|intermediate|hsc|ssc|10th|12th|diploma|associate)\\b',
      // generic
      '\\b(bachelor|bachelors|master|masters|ph\\.?d\\.?|doctorate)\\b'
    ].join('|'),
    'i'
  );
  const EDU_INSTITUTION_RE = /(university|institute|college|school|academy)/i;
  const EDU_BOARD_RE = /\b(board)\b/i;
  const EDU_MARKS_RE = /(grade\s*[:\-]?\s*([A-Za-z0-9+.\-/%]+)|\b(\d{1,3})\s*%)/i;
  const EDU_DURATION_RE = /\b(\d+\s*(?:years?|yrs?)(?:\s*,?\s*\d+\s*(?:months?|mos?))?|\d+\s*(?:months?|mos?))\b/i;
  const YEAR_RE = /\b(19|20)\d{2}\b/g;
  function cleanStr(s) {
    return String(s || '')
      .replace(/\u00A0/g, ' ')
      .replace(/\u200B/g, '')
      .replace(/\s+/g, ' ')
      .trim();
  }
  function getYears(line) {
    const years = [];
    const m = line.match(YEAR_RE);
    if (m) for (const y of m) years.push(parseInt(y, 10));
    return years;
  }
  function plausibleYear(y) {
    const now = new Date().getFullYear();
    return y >= 1970 && y <= now + 6; // allow ongoing degrees slightly ahead
  }
  function splitParts(line) {
    // Prefer pipes, then bullets, then dashes, then commas
    const byPipe = line.split('|').map(cleanStr).filter(Boolean);
    if (byPipe.length > 1) return byPipe;
    const byBullet = line.split('•').map(cleanStr).filter(Boolean);
    if (byBullet.length > 1) return byBullet;
    const byDash = line.split(' - ').map(cleanStr).filter(Boolean);
    if (byDash.length > 1) return byDash;
    return line.split(',').map(cleanStr).filter(Boolean);
  }
  function looksLikeWrongSection(line) {
    const s = line.toLowerCase();
    return (
      /\b(projects?|experience|work\s+history|employment|skills?|summary|objective|certifications?)\b/.test(s)
    );
  }
  function bound(s, max = 160) {
    s = cleanStr(s);
    return s.length > max ? s.slice(0, max) : s;
  }
  /* ---------- Hardened Education Parser ---------- */
 function parseEducation(block) {
  console.group('Education Parse');
  const lines = String(block || '')
    .split('\n')
    .map(cleanStr)
    .filter(Boolean);

  const items = [];
  let current = null;

  for (let raw of lines) {
    const line = cleanStr(raw);
    if (!line) continue;
    if (looksLikeWrongSection(line)) continue;

    // Extract basic info
    const years = getYears(line).filter(plausibleYear);
    const hasYear = years.length > 0;
    const hasDegree = EDU_DEGREE_RE.test(line);
    const hasInstitution = EDU_INSTITUTION_RE.test(line);

    // ---------- (1) Start of a new education entry ----------
    if ((hasDegree || hasInstitution) && hasYear) {
      if (current) items.push(current);

      const parts = splitParts(line);
      let course_name = '',
        school = '',
        board = '',
        marks = '',
        course_duration = '',
        details = '';

      // Marks & duration
      const markM = line.match(EDU_MARKS_RE);
      if (markM) marks = markM[2] || markM[3] || markM[0];
      const durM = line.match(EDU_DURATION_RE);
      if (durM) course_duration = durM[0];

      const passing_year = hasYear ? String(years[years.length - 1]) : '';

      // Token-based detection
      for (const p of parts) {
        if (!course_name && EDU_DEGREE_RE.test(p)) course_name = p;
        if (!school && EDU_INSTITUTION_RE.test(p)) school = p;
        if (!board && EDU_BOARD_RE.test(p))
          board = p.replace(/board[:\s-]*/i, '').trim();
      }

      // ---------- (2) EXTRA PATTERNS ----------
      if (!course_name && /in\s+[A-Za-z]+/.test(line)) {
        const m = line.match(/(B\.?Tech|B\.?Sc|B\.?A|M\.?Sc|M\.?Tech|M\.?A|MBA|PGDM|Diploma|Degree|Certificate)[^,;]*in\s+([^,]+)/i);
        if (m) {
          course_name = m[1];
          details = m[2];
        }
      }

      if (!course_name && /\((Computer|Science|Engineering|Commerce|Arts|PCM|IT|CS)\)/i.test(line)) {
        course_name = line.split(/\(/)[0].trim();
        details = line.match(/\(([^)]+)\)/)[1];
      }

      if (!course_name && /\bDiploma\b/i.test(line)) course_name = "Diploma";

      if (!school && /at\s+[A-Z][A-Za-z\s]+/.test(line)) {
        const m = line.match(/at\s+([A-Z][A-Za-z\s]+)/);
        school = m ? m[1].trim() : school;
      }

      if (!school && /\bUniversity\b/i.test(line))
        school = line.match(/[A-Z][A-Za-z\s]+University/i)?.[0] || school;

      if (!board && /(CBSE|ICSE|ISC|State Board|BTEUP)/i.test(line))
        board = line.match(/(CBSE|ICSE|ISC|State Board|BTEUP)/i)[1];

      // Extract marks, CGPA, or grade
      if (!marks && /(CGPA|GPA|Grade|Percent|Percentage)[:\s-]?\s*\d+(\.\d+)?%?/i.test(line)) {
        marks = line.match(/(CGPA|GPA|Grade|Percent|Percentage)[:\s-]?\s*([0-9.]+%?)/i)[2];
      }

      // Extract city if part of institution
      const cityMatch = line.match(/\b(Noida|Delhi|Mumbai|Pune|Bangalore|Hyderabad|Chennai|Kolkata)\b/i);
      if (cityMatch && school && !school.includes(cityMatch[1])) school += ', ' + cityMatch[1];

      // Fallback: dash split (School - Degree)
      if (!course_name || !school) {
        const dashSplit = line.split(/\s*[-|,]\s*/).map(cleanStr);
        if (!course_name && EDU_DEGREE_RE.test(dashSplit[0])) course_name = dashSplit[0];
        if (!school && EDU_INSTITUTION_RE.test(dashSplit[1])) school = dashSplit[1];
      }

      // Online / Certification / Training
      if (/coursera|udemy|edx|linkedin learning|training|certification/i.test(line)) {
        details += (details ? '\n' : '') + "Online Course / Certification";
      }

      // Handle divisions
      if (/division/i.test(line)) details += " Division";

      // ---------- Fallbacks ----------
      if (!course_name && /\bPGDM\b/i.test(line)) course_name = "PGDM";
      if (!course_name && /\bMBA\b/i.test(line)) course_name = "MBA";
      if (!course_name && /\bMCA\b/i.test(line)) course_name = "MCA";
      if (!course_name && /\bBCA\b/i.test(line)) course_name = "BCA";
      if (!course_name && /\bB\.?Tech\b/i.test(line)) course_name = "B.Tech";
      if (!course_name && /\bB\.?Sc\b/i.test(line)) course_name = "B.Sc";
      if (!course_name && /\bB\.?A\b/i.test(line)) course_name = "B.A";
      if (!course_name && /\bM\.?Tech\b/i.test(line)) course_name = "M.Tech";
      if (!course_name && /\bPh\.?D\b/i.test(line)) course_name = "Ph.D";

      // Sanity limits
      course_name = bound(course_name);
      school = bound(school);
      board = bound(board);
      marks = bound(marks, 40);
      course_duration = bound(course_duration, 40);

      // Accept only plausible entries
      if (course_name || school) {
        current = {
          school,
          board,
          passing_year,
          course_name,
          course_type: '',
          course_duration,
          marks,
          details,
        };
      } else {
        current = null;
      }
      continue;
    }

    // ---------- (3) Continuation / Bullets ----------
    if (current && /^[-•*]/.test(raw)) {
      const add = cleanStr(raw.replace(/^[-•*]\s*/, ''));
      if (add) {
        current.details = bound(
          (current.details ? current.details + ' ' : '') + add,
          400
        );
      }
      continue;
    }

    // (4) Handle standalone year or range lines (attach to previous)
    if (current && /^\d{4}\s*[-–]\s*\d{4}$/.test(line)) {
      current.course_duration = line;
      current.passing_year = line.split(/[-–]/)[1].trim();
      continue;
    }

    // (5) Handle specialization lines
    if (current && /specialization[:\-]/i.test(line)) {
      current.details += '\n' + line;
      continue;
    }
  }

  if (current) items.push(current);

  // ---------- (6) Cleanup ----------
  const seenSig = new Set();
  const cleaned = [];

  for (const it of items) {
    if (!it.passing_year || !plausibleYear(parseInt(it.passing_year, 10))) continue;
    if (!it.course_name && !it.school) continue;
    const sig = [it.course_name, it.school, it.passing_year].join('|').toLowerCase();
    if (seenSig.has(sig)) continue;
    seenSig.add(sig);
    cleaned.push(it);
  }

  console.groupEnd();
  return cleaned.slice(0, 8);
}

  // ------------------ PROJECT PARSER (With Date Detection) ------------------
  function parseProjects(block) {
  console.group("Projects Parse");
  if (!block) return [];

  const lines = block.split("\n").map(l => l.trim()).filter(Boolean);
  const projects = [];
  let current = null;

  for (let raw of lines) {
    const line = raw.trim();
    if (!line) continue;

    // 1️⃣ Common: "* Project Name - URL"
    const projectMatch = line.match(/^[•*\s-]*(?:project\s*[:\-]?\s*)?(.+?)(?:\s*[-|]\s*(https?:\/\/[^\s]+|www\.[^\s]+))?$/i);
    if ((/project/i.test(line) || /(https?:\/\/|www\.)/.test(line)) && projectMatch) {
      if (current) projects.push(current);
      const title = projectMatch[1].replace(/[:\-•]/g, "").trim();
      current = { project_title: title || "", client: "", start_date: "", end_date: "", location: "", details: "" };
      console.log("Project match:", title);
      continue;
    }

    // 2️⃣ Format: "Project: ChemXpert | Role: Developer"
    const labeled = line.match(/project[:\-]?\s*(.+?)(?:\s*[|,]\s*role[:\-]?\s*(.+))?/i);
    if (labeled) {
      if (current) projects.push(current);
      current = { project_title: labeled[1].trim(), client: "", start_date: "", end_date: "", location: "", details: "" };
      if (labeled[2]) current.details += "Role: " + labeled[2].trim();
      continue;
    }

    // 3️⃣ Format: "ChemXpert (Duration: Jan 2022 – May 2023)"
    const durationInline = line.match(/^(.+?)\s*\(.*(Jan|Feb|Mar|Apr|May|Jun|Jul|Aug|Sep|Oct|Nov|Dec|\d{4}).*[-–to]+.*\)$/i);
    if (durationInline) {
      if (current) projects.push(current);
      current = { project_title: durationInline[1].trim(), client: "", start_date: "", end_date: "", location: "", details: "" };
      const range = line.match(/(Jan|Feb|Mar|Apr|May|Jun|Jul|Aug|Sep|Oct|Nov|Dec|\d{4}).*[-–to]+.*(Present|Current|\d{4})/i);
      if (range) {
        const r = normalizeDateRange(range[1], range[2]);
        current.start_date = r.from;
        current.end_date = r.to;
      }
      continue;
    }

    // 4️⃣ "Tech Stack: Laravel, Vue"
    if (/tech(stack)?[:\-]/i.test(line) && current) {
      current.details += "\n" + line;
      continue;
    }

    // 5️⃣ "Tools Used:" or "Environment:"
    if (/(tools used|environment)[:\-]/i.test(line) && current) {
      current.details += "\n" + line;
      continue;
    }

    // 6️⃣ "Client:" or "Customer:"
    const clientMatch = line.match(/\b(client|customer)[:\-]\s*(.+)/i);
    if (clientMatch && current) {
      current.client = clientMatch[2].trim();
      continue;
    }

    // 7️⃣ "Location:" or "Based in:"
    const locMatch = line.match(/\b(location|based in|at)[:\-]?\s*(.+)/i);
    if (locMatch && current) {
      current.location = locMatch[2].trim();
      continue;
    }

    // 8️⃣ Date ranges
    const dateRange = line.match(
      /((?:Jan|Feb|Mar|Apr|May|Jun|Jul|Aug|Sep|Oct|Nov|Dec)[a-z]*\s*\d{4}|\d{4})\s*[-–to]+\s*((?:Jan|Feb|Mar|Apr|May|Jun|Jul|Aug|Sep|Oct|Nov|Dec)[a-z]*\s*\d{4}|Present|Current)/i
    );
    if (dateRange && current) {
      const r = normalizeDateRange(dateRange[1], dateRange[2]);
      current.start_date = r.from;
      current.end_date = r.to;
      continue;
    }

    // 9️⃣ "Role:" lines
    if (/role[:\-]/i.test(line) && current) {
      current.details += "\n" + line;
      continue;
    }

    // 🔟 "Description:" or "Overview:" lines
    if (/(description|overview|summary)[:\-]/i.test(line) && current) {
      current.details += "\n" + line;
      continue;
    }

    // 11️⃣ "Achievements:" block
    if (/achievements?/i.test(line) && current) {
      current.details += "\n" + line;
      continue;
    }

    // 12️⃣ "Responsibilities:" block
    if (/responsibilities?/i.test(line) && current) {
      current.details += "\n" + line;
      continue;
    }

    // 13️⃣ "Team Size: 4"
    if (/team\s*size[:\-]/i.test(line) && current) {
      current.details += "\n" + line;
      continue;
    }

    // 14️⃣ "Contribution:" lines
    if (/contribution[:\-]/i.test(line) && current) {
      current.details += "\n" + line;
      continue;
    }

    // 15️⃣ "Domain:" or "Industry:"
    if (/(domain|industry)[:\-]/i.test(line) && current) {
      current.details += "\n" + line;
      continue;
    }

    // 16️⃣ "Demo:" or "GitHub:" links
    if (/(demo|github|link)[:\-]\s*(https?:\/\/[^\s]+|www\.[^\s]+)/i.test(line) && current) {
      current.details += "\n" + line;
      continue;
    }

    // 17️⃣ "Personal Project" or "Academic Project"
    if (/(personal|academic)\s*project/i.test(line)) {
      if (current) projects.push(current);
      const title = line.replace(/[:\-•]/g, "").trim();
      current = { project_title: title, client: "", start_date: "", end_date: "", location: "", details: "" };
      continue;
    }

    // 18️⃣ "Project handled at CompanyName"
    const handled = line.match(/project\s*handled\s*at\s*(.+)/i);
    if (handled) {
      if (current) projects.push(current);
      current = { project_title: handled[1].trim(), client: handled[1].trim(), start_date: "", end_date: "", location: "", details: "" };
      continue;
    }

    // 19️⃣ Multi-project line "ChemXpert, Clival, HRMS"
    if (/[,;]\s*[A-Z]/.test(line) && /(project|chemxpert|clival|hrms)/i.test(line)) {
      const names = line.split(/[,;]+/).map(s => s.trim());
      for (const n of names) {
        projects.push({ project_title: n, client: "", start_date: "", end_date: "", location: "", details: "" });
      }
      current = null;
      continue;
    }

    // 20️⃣ "Name - Description" general fallback
    if (/^([A-Za-z].+?)\s*[-:]\s*.+/.test(line) && !/(role|client|tech|tool|env)/i.test(line) && !current) {
      const parts = line.split(/[-:]/);
      if (parts.length >= 2) {
        current = { project_title: parts[0].trim(), client: "", start_date: "", end_date: "", location: "", details: parts.slice(1).join(" - ").trim() };
        continue;
      }
    }

    // Default: Treat as project detail text
    if (current) {
      const cleanLine = line.replace(/^[•*\s-]+/, "").trim();
      if (cleanLine) current.details += (current.details ? "\n" : "") + cleanLine;
    }
  }

  if (current) projects.push(current);
  console.groupEnd();
  return projects;
}

  function parseSkills(block) {
    console.group('Skills Parse');
    console.group(block);
    if (!block || typeof block !== 'string') return [];
    // Normalize text
    let body = block
      .replace(/^technical\s+skills.*$/i, '')
      .replace(/^skills.*$/i, '')
      .replace(/[\r\n]+/g, ' ')
      .replace(/\s{2,}/g, ' ')
      .trim()
      .toLowerCase();
    // Split into possible skill items - UPGRADE: Handle | better
    const candidates = body.split(/[,;•|\/]+/).map(s => s.trim()).filter(Boolean);
    const cleaned = [];
    const seen = new Set();
    // Common irrelevant / non-skill keywords
    const blacklist = [
      'address', 'email', 'linkedin', 'twitter', 'github', 'instagram', 'facebook',
      'notice', 'period', 'salary', 'company', 'location', 'sector', 'year',
      'fluent', 'languages', 'known', 'english', 'hindi', 'name', 'phone', 'mobile',
      'project', 'summary', 'profile', 'objective', 'developer', 'details'
    ];
    // Common location and generic words (prevent "Noida", "Uttar Pradesh", etc.)
    const locationWords = [
      'india', 'noida', 'delhi', 'mumbai', 'pune', 'bangalore', 'bengaluru', 'gurgaon',
      'gurugram', 'hyderabad', 'chennai', 'kolkata', 'lucknow', 'ahmedabad', 'uttar', 'pradesh',
      'maharashtra', 'ncr', 'kerala', 'rajasthan'
    ];
    // Acceptable tech-related tokens (prefix/suffix patterns)
    const techIndicators = [
      'js', 'node', 'react', 'vue', 'angular', 'laravel', 'php', 'html', 'css', 'java',
      'python', 'django', 'flask', 'express', 'mysql', 'postgres', 'mongodb', 'docker',
      'kubernetes', 'git', 'aws', 'azure', 'ci', 'cd', 'rest', 'api', 'devops', 'c#',
      'c++', '.net', 'typescript', 'next', 'nuxt', 'tensorflow', 'pytorch', 'redis',
      'flutter', 'kotlin', 'swift', 'jira', 'jira', 'spring', 'boot'
    ];
    for (let raw of candidates) {
      let skill = raw.trim();
      // Skip junk or long sentences
      if (!skill || skill.length < 2 || skill.length > 40) continue;
      // Skip if it looks like a sentence
      if (skill.split(' ').length > 3) continue;
      // Skip known non-skill terms
      if (blacklist.some(b => skill.includes(b))) continue;
      if (locationWords.some(l => skill.includes(l))) continue;
      // Clean unwanted punctuation
      skill = skill.replace(/[^a-z0-9+.#\- ]/gi, ' ').replace(/\s+/g, ' ').trim();
      if (!skill) continue;
      // Check if at least one tech keyword is present
      const isLikelyTech = techIndicators.some(t => skill.includes(t));
      // Final validation: must contain letters or digits (no empty terms)
      if (!/[a-z0-9]/i.test(skill)) continue;
      // Accept only real skills
      if (isLikelyTech || skill.length <= 15) {
        // Capitalize
        const formatted = skill.charAt(0).toUpperCase() + skill.slice(1);
        if (!seen.has(formatted.toLowerCase())) {
          cleaned.push(formatted);
          seen.add(formatted.toLowerCase());
        }
      }
    }
    console.groupEnd();
    return cleaned;
  }
  function parseHobbies(block) {
  console.group('Hobbies Parse');
  if (!block) return [];
  const clean = block
    .replace(/^[-•*.\s]+/gm, '') // remove bullets like •, *, -, .
    .replace(/\n{2,}/g, '\n')
    .replace(/\r/g, '\n')
    .trim();
  // Split by commas, semicolons, or newlines
  const rawHobbies = clean.split(/[,;•*\n]+/).map(h => h.trim()).filter(Boolean);
  const hobbies = [];
  const seen = new Set();
  for (let h of rawHobbies) {
    h = h
      .replace(/^(and|including|like|such as)\s+/i, '')
      .replace(/[^a-zA-Z\s]/g, '')
      .replace(/\s+/g, ' ')
      .trim();
    if (!h || h.length < 2) continue;
    if (seen.has(h.toLowerCase())) continue;
    seen.add(h.toLowerCase());
    hobbies.push(h.charAt(0).toUpperCase() + h.slice(1));
  }
  console.groupEnd();
  return hobbies;
}
  function parseIntroduction(block) {
    console.group('Introduction Parse');
    if (!block) return '';
    const lines = block.split('\n').map(l => l.trim()).filter(Boolean);
    const intro = lines.slice(0, 5).join(' ').slice(0, 600);
    console.groupEnd();
    return intro;
  }
  // ------------------ HEADER INFO ------------------
  function cleanPhone(raw) { return raw.replace(/[^\d+]/g, '').trim(); }
  function isValidPhone(p) { const digits = p.replace(/\D/g, ''); return digits.length >= 7 && digits.length <= 15 && !/^(19|20)\d{2}$/.test(digits); }
 function tryFillScalarsFromText(text) {
  // --- Clean input ---
  text = (text || "")
    .replace(/\r/g, "\n")
    .replace(/\u00a0/g, " ")
    .replace(/\u200B/g, "")
    .replace(/\uFEFF/g, "")
    .trim();

  // ✅ NEW: Remove section data using SECTION_CONFIG (before name/email parsing)
  if (typeof SECTION_CONFIG !== "undefined") {
    const allKeys = Object.values(SECTION_CONFIG)
      .flat()
      .map(k => k.replace(/[.*+?^${}()|[\]\\]/g, "\\$&"))
      .join("|");
    const sectionRegex = new RegExp(`\\b(${allKeys})\\b`, "i");
    const linesAll = text.split("\n").map(l => l.trim()).filter(Boolean);
    const cutIndex = linesAll.findIndex(line => sectionRegex.test(line));
    if (cutIndex !== -1) {
      text = linesAll.slice(0, cutIndex).join("\n");
    }
  }

  // --- Continue your original logic ---
  const lines = text.split("\n").map(l => l.trim()).filter(Boolean);
  const firstPart = lines.slice(0, 15).join(" "); // top 15 lines only

  // --- EMAIL ---
  const emailMatch = firstPart.match(/[A-Z0-9._%+-]+@[A-Z0-9.-]+\.[A-Z]{2,}/i);
  const email = emailMatch ? emailMatch[0] : "";

  // --- PHONE ---
  const phoneMatches = Array.from(firstPart.matchAll(/(\+?\s*\d[\d\s().\-]{6,}\d)/g));
  let phone = "";
  for (const m of phoneMatches) {
    const digits = m[0].replace(/[^\d+]/g, "").trim();
    if (digits.length >= 7 && digits.length <= 15) {
      phone = digits;
      break;
    }
  }

  // --- NAME EXTRACTION (Improved) ---
  let cleanHeader = firstPart
    .replace(/[A-Z0-9._%+-]+@[A-Z0-9.-]+\.[A-Z]{2,}/gi, "")
    .replace(/(\+?\s*\d[\d\s().\-]{6,}\d)/g, "")
    .replace(/https?:\/\/[^\s]+/gi, "")
    .replace(/\b(linkedin|github|twitter|instagram|facebook)\.com\/[^\s]+/gi, "")
    .replace(/\b(address|location|profile|summary|resume|cv|technologies)\b.*$/i, "")
    .replace(/[|•,:;\/\-]+/g, " ")
    .replace(/\s{2,}/g, " ")
    .trim();

  const parts = cleanHeader.split(/\s+/).filter(w => /^[A-Za-z.'-]+$/.test(w));
  const NON_NAME_TOKENS = new Set([
    'india', 'usa', 'canada', 'uk', 'united', 'states', 'england', 'delhi', 'noida', 'gurgaon',
    'mumbai', 'pune', 'bangalore', 'hyderabad', 'chennai', 'kolkata', 'ncr', 'new', 'york',
    'resume', 'cv', 'profile', 'developer', 'engineer', 'technologies'
  ]);
  const nameTokens = parts.filter(w => !NON_NAME_TOKENS.has(w.toLowerCase()));

  function titleCase(s) {
    return s.split(/\s+/).map(w =>
      w.length === 1 ? w.toUpperCase() : (w[0].toUpperCase() + w.slice(1).toLowerCase())
    ).join(" ");
  }

  const candidate = nameTokens.slice(0, 4);
  let first_name = "", last_name = "";

  if (candidate.length === 1) {
    first_name = titleCase(candidate[0]);
  } else if (candidate.length === 2) {
    [first_name, last_name] = candidate.map(titleCase);
  } else if (candidate.length > 2) {
    first_name = titleCase(candidate[0]);
    last_name = titleCase(candidate.slice(1).join(" "));
  }

  // --- ADDRESS DETECTION (Improved) ---
  let address = "", address2 = "";

  // Step 1: Find line that looks like address but exclude contact lines
  const addressLine = lines.find(line =>
    /(address|location|sector|road|street|noida|delhi|india|city|block|pin|zip)/i.test(line) &&
    !/@|mail|email|phone|\+?\d{6,}/i.test(line)
  );

  if (addressLine) {
    let rawAddress = addressLine
      .replace(/^(address|location)[:\-]?\s*/i, "")
      .replace(/[|•;]/g, ",")
      .replace(/\s+/g, " ")
      .trim();

    // Step 2: Remove any lingering email/phone content
    rawAddress = rawAddress
      .replace(/[A-Z0-9._%+-]+@[A-Z0-9.-]+\.[A-Z]{2,}/gi, "")
      .replace(/(\+?\s*\d[\d\s().\-]{6,}\d)/g, "")
      .replace(/[|•;]/g, ",")
      .replace(/\s{2,}/g, " ")
      .trim();

    // Step 3: Split intelligently
    const parts = rawAddress.split(/,|\s-\s/).map(p => p.trim()).filter(Boolean);

    if (parts.length === 1) {
      address = parts[0];
    } else if (parts.length >= 2) {
      address = parts.slice(0, Math.ceil(parts.length / 2)).join(", ");
      address2 = parts.slice(Math.ceil(parts.length / 2)).join(", ");
    }

    // Step 4: Detect pin/zip
    const zipMatch = rawAddress.match(/\b\d{5,6}\b/);
    if (zipMatch && !address2.includes(zipMatch[0])) {
      address2 = address2 ? `${address2}, ${zipMatch[0]}` : zipMatch[0];
    }
  }

  // Optional fallback — last 2 lines may contain location
  if (!address && !address2) {
    const possible = lines.filter(l =>
      /(india|usa|canada|delhi|noida|street|sector|road|avenue|pincode)/i.test(l)
    );
    if (possible.length) {
      const rawAddress = possible.slice(-2).join(", ");
      const parts = rawAddress.split(/,|\s-\s/).map(p => p.trim()).filter(Boolean);
      address = parts[0] || "";
      address2 = parts.slice(1).join(", ");
    }
  }

  return { first_name, last_name, email, phone, address, address2 };
}

  // UPGRADE: Function to clean text by removing header lines after extracting scalars
  function cleanTextAfterHeaderExtraction(text, scalars) {
    const lines = text.split("\n").map(l => l.trim()).filter(Boolean);
    // Find the index after which sections likely start (after first 15 lines or until a section header)
    let headerEndIndex = 15; // Default to after first 15 lines
    for (let i = 0; i < lines.length; i++) {
      if (i >= 15) break;
      const line = lines[i];
      // Stop at first detected section header to avoid cutting intro
      if (detectHeader(line, i, lines.length)) {
        headerEndIndex = i;
        break;
      }
      // Also stop if line contains potential section content (e.g., dates, degrees)
      if (/(\b(19|20)\d{2}\b|\b(B\.?Tech|M\.?Tech|MBA|MCA|BCA|B\.?E\.?|M\.?E\.?|BSc|MSc|B\.?Com|M\.?Com|BBA|BA|MA|Ph\.?D|Diploma|High School|Intermediate|BS|MS|BA|BS\.?c|MS\.?c|B\.?A\.?|M\.?A\.?|Associate|Bachelor|Master|Doctorate)\b)/i.test(line)) {
        headerEndIndex = i;
        break;
      }
    }
    // Remove lines that contain extracted scalars to avoid bleed
    const cleanedLines = lines.filter((line, index) => {
      if (index < headerEndIndex) return false; // Skip header lines
      // Skip lines with email/phone if not already in header
      if (scalars.email && line.includes(scalars.email)) return false;
      if (scalars.phone && line.includes(scalars.phone.replace(/[^\d+]/g, ''))) return false;
      if ((scalars.first_name || scalars.last_name) && (line.includes(scalars.first_name) || line.includes(scalars.last_name))) return false;
      if ((scalars.address || scalars.address2) && (line.includes(scalars.address) || line.includes(scalars.address2))) return false;
      return true;
    });
    return cleanedLines.join('\n').trim();
  }
  function parseSocialLinks(text) {
    const links = {
      facebook: '',
      twitter: '',
      instagram: '',
      pinterest: '',
      skype: '',
      linkedin: '',
      websitelink: ''
    };
    const urlRegex = /(https?:\/\/[^\s)]+)/gi;
    const matches = text.match(urlRegex) || [];
    for (const url of matches) {
      const lower = url.toLowerCase();
      if (lower.includes('linkedin.com')) links.linkedin = url;
      else if (lower.includes('facebook.com')) links.facebook = url;
      else if (lower.includes('twitter.com') || lower.includes('x.com')) links.twitter = url;
      else if (lower.includes('instagram.com')) links.instagram = url;
      else if (lower.includes('pinterest.com')) links.pinterest = url;
      else if (lower.includes('skype:') || lower.includes('skype.com')) links.skype = url;
      else if (lower.includes('github.com') || lower.includes('portfolio') || lower.includes('website') || lower.includes('http')) {
        if (!links.websitelink) links.websitelink = url;
      }
    }
    return links;
  }
  // 🌍 Global cache for valid language names
  let VALID_LANGUAGES = [];
  // ✅ Fetch and cache full language list dynamically
  async function loadLanguageList() {
    if (VALID_LANGUAGES.length) return VALID_LANGUAGES;
    try {
      const response = await fetch('https://restcountries.com/v3.1/all?fields=languages');
      const countries = await response.json();
      const set = new Set();
      countries.forEach(c => {
        if (c.languages) {
          Object.values(c.languages)
            .filter(l => typeof l === 'string' && l.length > 1)
            .forEach(l => set.add(l.toLowerCase().trim()));
        }
      });
      VALID_LANGUAGES = Array.from(set);
      localStorage.setItem('VALID_LANGUAGES', JSON.stringify(VALID_LANGUAGES));
      console.log(`✅ Loaded ${VALID_LANGUAGES.length} languages from API`);
    } catch (err) {
      console.warn('⚠️ Could not fetch languages, using cached/fallback:', err);
      VALID_LANGUAGES = JSON.parse(localStorage.getItem('VALID_LANGUAGES') || '[]');
    }
    return VALID_LANGUAGES;
  }
  // 🧠 Parse any language name dynamically
  function parseLanguages(text) {
    console.group('Languages Parse');
    if (!text || typeof text !== 'string') return [];
    const langs = [];
    const seen = new Set();
    // ✅ Known language words (keep this list flexible but cover common ones)
    const languageNames = [
      'english', 'hindi', 'french', 'german', 'spanish', 'italian', 'bengali', 'marathi', 'tamil',
      'telugu', 'kannada', 'gujarati', 'punjabi', 'urdu', 'malayalam', 'oriya', 'russian',
      'chinese', 'japanese', 'arabic', 'portuguese', 'nepali', 'sanskrit', 'thai', 'korean'
    ];
    // ✅ Helper to guess proficiency
    const guessProficiency = str => {
      if (/fluent|native|excellent|proficient/i.test(str)) return 'Fluent';
      if (/intermediate|good|moderate/i.test(str)) return 'Intermediate';
      if (/basic|beginner|elementary/i.test(str)) return 'Beginner';
      return '';
    };
    // ✅ Normalize text (replace bullets, newlines)
    const cleanText = text
      .replace(/\r/g, '\n')
      .replace(/[-•–—*]+/g, '-') // UPGRADE: Add *
      .replace(/\n{2,}/g, '\n')
      .trim();
    // ✅ Split by new lines or semicolons, but also process multiple in one line
    const lines = cleanText.split(/\n|;/).map(l => l.trim()).filter(Boolean);
    for (const line of lines) {
      // 🧩 Step 1: detect multiple languages in a single line
      const pattern = new RegExp(`(${languageNames.join('|')})`, 'gi');
      const matches = line.match(pattern);
      if (matches) {
        for (const match of matches) {
          const lang = match.trim();
          if (!lang) continue;
          const proficiency = guessProficiency(line);
          const scaleMatch = line.match(/\b([1-9]|10)\s*\/?\s*10\b/);
          const scale = scaleMatch ? scaleMatch[1] : '';
          const formatted = lang.charAt(0).toUpperCase() + lang.slice(1);
          if (!seen.has(formatted.toLowerCase())) {
            langs.push({ language: formatted, proficiency, scale });
            seen.add(formatted.toLowerCase());
          }
        }
      }
    }
    console.groupEnd();
    return langs;
  }
  // ------------------ XLSX TEXT EXTRACTION ------------------
  function extractTextFromXlsx(arrayBuffer) {
    const wb = XLSX.read(new Uint8Array(arrayBuffer), { type: 'array', cellText: true, raw: false });
    let out = [];
    wb.SheetNames.forEach(name => {
      const ws = wb.Sheets[name];
      const rows = XLSX.utils.sheet_to_json(ws, { header: 1, blankrows: false });
      for (const r of rows) {
        const line = (r || []).map(v => (v == null ? '' : String(v))).join(' | ').trim();
        if (line) out.push(line);
      }
    });
    return Array.from(new Set(out)).join('\n');
  }
  // ------------------ FILL FORM ------------------
  async function fillFormFromText(text) {
 
    console.group('Overall Parse');
    // UPGRADE: First extract scalars (header info: name, email, phone, address)
    const scal = tryFillScalarsFromText(text);
    // UPGRADE: Clean the text by removing header lines and scalar-containing lines
    let cleanedText = cleanTextAfterHeaderExtraction(text, scal);

   // ✅ Normalize line breaks & spacing for better header detection
cleanedText = cleanedText.replace(
  /(CURRICULUM VITAE|CARRIER OBJECTIVE|WORK EXPERIENCE|Educational Qualification|Computer Skills)/gi,
  "\n\n$1\n\n"
);
    const sections = splitIntoSections(cleanedText);
    const exp = parseExperience(sections.experience);
    const edu = parseEducation(sections.education);
    const pro = parseProjects(sections.projects);
    const skl = parseSkills(sections.skills);
    const intro = parseIntroduction(sections.introduction);
    const profess = extractProfessionalDetails(cleanedText, exp, edu); // Use cleaned text
    const social = parseSocialLinks(cleanedText); // Use cleaned text
    const langs = await parseLanguages(sections.skills + '\n' + cleanedText); // Use cleaned text
    const hob = parseHobbies(sections.hobbies);
    // Fill fields
    fillProfessionalFields(profess);
    setByName('first_name', scal.first_name);
    setByName('last_name', scal.last_name);
    setByName('email', scal.email);
    setByName('phone', scal.phone);
    setByName('introduction', intro);
    setByName('address', scal.address);
    setByName('address2', scal.address2);
  
    setByName('social_links[facebook]', social.facebook);
    setByName('social_links[twitter]', social.twitter);
    setByName('social_links[instagram]', social.instagram);
    setByName('social_links[pinterest]', social.pinterest);
    setByName('social_links[skype]', social.skype);
    setByName('social_links[linkedin]', social.linkedin);
    setByName('social_links[websitelink]', social.websitelink);
    // 🌐 Languages Auto-fill
    if (langs && langs.length) {
      // Ensure enough rows exist
      ensureRows('language_known', langs.length, 'language');
      langs.forEach((lang, index) => {
        const nameLang = `language_known[${index}][language]`;
        const nameProf = `language_known[${index}][proficiency]`;
        const nameScale = `language_known[${index}][scale]`;
        // Fill language name
        setByName(nameLang, lang.language);
        // Handle dropdowns for proficiency (if exists)
        const profSelect = document.querySelector(`[name="${CSS.escape(nameProf)}"]`);
        if (profSelect && lang.proficiency) {
          profSelect.value = lang.proficiency;
          profSelect.dispatchEvent(new Event('change', { bubbles: true }));
        }
        // Fill scale if input exists
        const scaleInput = document.querySelector(`[name="${CSS.escape(nameScale)}"]`);
        if (scaleInput && lang.scale) {
          scaleInput.value = lang.scale;
          scaleInput.dispatchEvent(new Event('input', { bubbles: true }));
        }
      });
    }
    console.log(exp)
    const previousExp = exp.slice(1);
    fillArray('previous_experience', previousExp, ['company_name', 'designation', 'location', 'job_profile', 'start_date', 'end_date']);
    if (exp && exp.length > 0) {
  const currentExp = exp[0]; // take 1st one
  setByName('current_experience[joining_date]', currentExp.start_date || '');
  setByName('current_experience[company_name]', currentExp.company_name || '');
  setByName('current_experience[designation]', currentExp.designation || '');
  setByName('current_experience[job_profile]', currentExp.job_profile || '');
}
    fillArray('education_detail', edu, ['school', 'board', 'passing_year', 'course_name', 'course_type', 'course_duration', 'marks', 'details']);
    fillArray('projects', pro, ['project_title', 'client', 'start_date', 'end_date', 'location', 'details']);
    fillSelect2Skills(skl);
    fillSelect2Hobbies(hob);
    console.groupEnd();
    if (window.Swal) {
      Swal.fire({ icon: 'success', title: 'Extraced', text: 'Resume sections were auto-filled.' });
    } else {
      alert('Parsed successfully.');
    }
  }
  // ------------------ PDF ------------------
  async function parsePDF(file) {
    const reader = new FileReader();
    return new Promise((resolve, reject) => {
      reader.onload = async e => {
        try {
          const pdf = await pdfjsLib.getDocument({ data: e.target.result }).promise;
          let text = '';
          for (let i = 1; i <= pdf.numPages; i++) {
            const page = await pdf.getPage(i);
            const content = await page.getTextContent();
            let lastY = null, pageText = '';
            for (const item of content.items) {
              if (lastY !== null && Math.abs(item.transform[5] - lastY) > 8) pageText += '\n';
              pageText += item.str + ' ';
              lastY = item.transform[5];
            }
            text += pageText.trim() + '\n';
          }
          resolve(text);
        } catch (err) { reject(err); }
      };
      reader.onerror = reject;
      reader.readAsArrayBuffer(file);
    });
  }
  // ------------------ FILE HANDLER ------------------
  async function parseFile(file) {
    const ext = (file.name.split('.').pop() || '').toLowerCase();
    if (ext === 'docx') {
      const r = new FileReader();
      r.onload = e => mammoth.extractRawText({ arrayBuffer: e.target.result })
        .then(res => fillFormFromText(res.value))
        .catch(() => alert('Could not read DOCX'));
      r.readAsArrayBuffer(file);
    } else if (ext === 'pdf') {
      try {
        const text = await parsePDF(file);
        fillFormFromText(text);
      } catch (e) {
        console.error(e);
        alert('Could not read PDF');
      }
    } else if (ext === 'xlsx' || ext === 'xls') {
      const r = new FileReader();
      r.onload = (e) => {
        const text = extractTextFromXlsx(e.target.result);
        if (!text || text.trim().length < 10) {
          if (window.Swal) {
            Swal.fire({
              icon: 'warning',
              title: 'No text found',
              html: 'This Excel file may use text boxes. Export it as <b>PDF</b> or <b>DOCX</b> instead.'
            });
          } else {
            alert('No text found in Excel. Export as PDF or DOCX.');
          }
          return;
        }
        fillFormFromText(text);
      };
      r.readAsArrayBuffer(file);
    } else {
      alert('Please upload a .pdf, .docx, or .xlsx file');
    }
  }
  function showSpinner() {
    const spinner = document.getElementById('resumeSpinner');
    if (spinner) spinner.style.display = 'block';
  }
  function hideSpinner() {
    const spinner = document.getElementById('resumeSpinner');
    if (spinner) spinner.style.display = 'none';
  }
  function safeDispatch(el, eventType) {
    try {
      el.dispatchEvent(new Event(eventType, { bubbles: true }));
    } catch (e) {
      console.warn(`⚠️ Event '${eventType}' failed for: ${el.name || el.id}`, e.message);
    }
  }
  function clearFormData() {
    try {
      console.group('🧹 Clearing form data...');
      // --- Basic text inputs & textareas ---
      document.querySelectorAll('input[type="text"], input[type="email"], input[type="tel"], input[type="number"], textarea')
        .forEach(el => {
          el.value = '';
          safeDispatch(el, 'input');
          safeDispatch(el, 'change');
        });
      // --- Regular <select> elements (non-Select2) ---
      document.querySelectorAll('select')
        .forEach(sel => {
          // Avoid resetting hidden or Select2-bound elements twice
          if (sel.classList.contains('select2-hidden-accessible')) return;
          sel.selectedIndex = -1;
          safeDispatch(sel, 'change');
        });
      // UPGRADE: Target dynamic fields
      document.querySelectorAll('[name*="experience"], [name*="education"], [name*="project"], [name*="language"], [name*="skill"], [name*="hobby"]').forEach(el => {
        if (el.tagName === 'SELECT' && el.classList.contains('select2-hidden-accessible')) return;
        el.value = el.type === 'select-multiple' ? [] : '';
        safeDispatch(el, 'input');
        safeDispatch(el, 'change');
      });
      // --- Select2 fields (skills, hobbies, etc.) ---
      if (window.jQuery && jQuery.fn.select2) {
        ['#key_skills', '#hobbies'].forEach(id => {
          const $el = jQuery(id);
          if ($el.length) {
            try {
              $el.val([]).trigger('change.select2');
            } catch (e) {
              console.warn(`⚠️ Failed to reset Select2: ${id}`, e);
            }
          }
        });
        // Reset any remaining select2 instances
        jQuery('.select2').each(function () {
          try {
            jQuery(this).val(null).trigger('change.select2');
          } catch (e) {
            console.warn('⚠️ Select2 reset skipped for:', this.name);
          }
        });
      }
      console.log('✅ Form cleared successfully.');
      console.groupEnd();
    } catch (err) {
      console.error('❌ Error clearing form:', err);
    }
  }
  // UPGRADE: Custom parser hook
  window.registerCustomParser = function(section, parserFn) {
    // e.g., window.registerCustomParser('certifications', customParseCert);
    // Implementation: Override in splitIntoSections or fillFormFromText if needed
    console.log(`Custom parser registered for: ${section}`);
  };
  // ------------------ INIT ------------------
  document.addEventListener('DOMContentLoaded', () => {
    const input = document.getElementById('resumeFile');
    if (!input) return;
    input.addEventListener('change', e => {
      const file = e.target.files?.[0];
      if (!file) return;
      const startParsing = () => {
        clearFormData(); // 🧹 clear all old data first
        showSpinner();
        Promise.resolve(parseFile(file))
          .catch(err => {
            console.error('Parsing failed:', err);
            alert('Resume parsing failed.');
          })
          .finally(() => {
            hideSpinner();
            // input.value = ''; 
          });
      };
      if (window.Swal) {
        Swal.fire({
          title: 'Extract resume?',
          text: 'This will replace your existing form data.',
          icon: 'warning',
          showCancelButton: true
        }).then(r => r.isConfirmed && startParsing());
      } else {
        if (confirm('Parse resume and overwrite all form data?')) startParsing();
      }
    });
    // Pre-load languages
    loadLanguageList();
    console.log('Scalable Resume Parser Loaded');
  });
})();