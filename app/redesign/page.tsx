import Image from 'next/image';
import Link from 'next/link';
import { ArrowRight, BookOpen, Heart, ShieldCheck, Sparkles, Star } from 'lucide-react';
import styles from './redesign.module.css';

const highlights = [
  { icon: ShieldCheck, title: 'Safe & nurturing', color: 'green' },
  { icon: BookOpen, title: 'Joyful learning', color: 'yellow' },
  { icon: Heart, title: 'Care that feels like home', color: 'pink' },
];

const programs = [
  { name: 'Little Rockets', age: 'Play Group · 2–3 years', color: 'coral', icon: '🚀' },
  { name: 'Moon Explorers', age: 'Nursery · 3–4 years', color: 'green', icon: '🌙' },
  { name: 'Astro Champs', age: 'LKG · 4–5 years', color: 'blue', icon: '⭐' },
  { name: 'Space Innovators', age: 'UKG · 5–6 years', color: 'yellow', icon: '🪐' },
];

export default function RedesignPreview() {
  return (
    <main id="redesign-page" className={styles.page}>
      <section className={styles.hero} aria-labelledby="redesign-title">
        <div className={styles.stars} aria-hidden="true" />
        <div className={`${styles.doodle} ${styles.doodleOne}`} aria-hidden="true">✦</div>
        <div className={`${styles.doodle} ${styles.doodleTwo}`} aria-hidden="true">✧</div>
        <div className={`${styles.doodle} ${styles.doodleThree}`} aria-hidden="true">✦</div>
        <div className={`${styles.cloud} ${styles.cloudOne}`} aria-hidden="true" />
        <div className={`${styles.cloud} ${styles.cloudTwo}`} aria-hidden="true" />
        <div className={`${styles.cloud} ${styles.cloudThree}`} aria-hidden="true" />
        <div className={styles.paperPlane} aria-hidden="true">➤</div>

        <div className={styles.heroInner}>
          <div className={styles.copy}>
            <p className={styles.eyebrow}><Sparkles size={15} /> Welcome to Best Preschool and Day Care</p>
            <h1 id="redesign-title">Where little minds<br />find <span>big adventures.</span></h1>
            <p className={styles.intro}>A safe, colorful, and joyful place for your child to grow. Every little explorer finds their smile here.</p>
            <div className={styles.actions}>
              <Link href="/admission" className={styles.primaryButton}>Enroll Now <ArrowRight size={18} /></Link>
              <Link href="/Ourcenters" className={styles.secondaryButton}>Find a centre <span aria-hidden="true">↗</span></Link>
            </div>
            <div className={styles.highlights}>
              {highlights.map(({ icon: Icon, title, color }) => (
                <div className={styles.highlight} key={title}>
                  <span className={`${styles.highlightIcon} ${styles[color]}`}><Icon size={17} /></span>
                  <span>{title}</span>
                </div>
              ))}
            </div>
          </div>

          <div className={styles.art} aria-label="Children exploring and learning together">
            <div className={styles.orbit} />
            <div className={styles.orbitInner} />
            <div className={styles.sunBadge}>☀</div>
            <div className={styles.starBadge}>★</div>
            <div className={styles.artImage}>
              <Image src="/hero.png" alt="A joyful group of children playing together" fill priority sizes="(max-width: 768px) 90vw, 45vw" />
            </div>
            <div className={styles.pencil} aria-hidden="true">✏️</div>
            <div className={styles.artNote}><span>little steps,</span><strong>big dreams!</strong></div>
          </div>
        </div>
        <svg className={styles.heroWave} viewBox="0 0 1440 100" preserveAspectRatio="none" aria-hidden="true">
          <path d="M0,46 C170,92 310,20 480,45 C650,71 750,91 920,49 C1100,5 1240,77 1440,36 L1440,100 L0,100 Z" />
        </svg>
      </section>

      <section className={styles.below}>
        <div className={styles.welcomeCard}>
          <div className={styles.miniArt}><span>🎒</span><span>🖍️</span><span>🧸</span></div>
          <div className={styles.welcomeCopy}><span className={styles.kicker}>A happy place to grow</span><h2>Every child is <em>unique & special.</em></h2><p>We help little learners build confidence, curiosity, and a love for discovering something new every day.</p></div>
          <div className={styles.stat}><strong>2–6</strong><span>years of joyful learning</span></div>
          <div className={styles.stat}><strong>4</strong><span>learning journeys</span></div>
          <div className={styles.stat}><strong>♡</strong><span>care in every little detail</span></div>
        </div>

        <div className={styles.programSection}>
          <div className={styles.programIntro}>
            <span className={styles.kicker}>Pick your adventure</span>
            <h2>Our <em>programs</em></h2>
            <p>From first discoveries to school-ready confidence, there’s a happy next step for every age.</p>
            <Link href="/Programs" className={styles.programLink}>Explore all programs <ArrowRight size={17} /></Link>
          </div>
          <div className={styles.programGrid}>
            {programs.map((program) => (
              <Link href="/Programs" key={program.name} className={`${styles.programCard} ${styles[program.color]}`}>
                <span className={styles.programEmoji}>{program.icon}</span>
                <span className={styles.programName}>{program.name}</span>
                <span className={styles.programAge}>{program.age}</span>
                <span className={styles.cardArrow}><ArrowRight size={15} /></span>
              </Link>
            ))}
          </div>
          <div className={styles.bottomNote}><Star size={15} fill="currentColor" /> Confidence, happiness, and school-ready <Star size={15} fill="currentColor" /></div>
        </div>
      </section>
    </main>
  );
}
