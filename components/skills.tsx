"use client"

import { useEffect, useRef, useState } from "react"
import {
  SiPhp,
  SiLaravel,
  SiNodedotjs,
  SiMysql,
  SiReact,
  SiNextdotjs,
  SiJavascript,
  SiTypescript,
  SiTailwindcss,
  SiFlutter,
  SiDart,
  SiGit,
} from "react-icons/si"
import { Database, Shield, Code2, Rocket } from "lucide-react"

const skillCategories = [
  {
    category: "Backend",
    color: "primary",
    skills: [
      { name: "PHP", icon: SiPhp },
      { name: "Laravel", icon: SiLaravel },
      { name: "Node.js", icon: SiNodedotjs },
      { name: "SQL", icon: Database },
      { name: "MySQL", icon: SiMysql },
    ],
  },
  {
    category: "Frontend",
    color: "accent",
    skills: [
      { name: "React", icon: SiReact },
      { name: "Next.js", icon: SiNextdotjs },
      { name: "JavaScript", icon: SiJavascript },
      { name: "TypeScript", icon: SiTypescript },
      { name: "Tailwind CSS", icon: SiTailwindcss },
    ],
  },
  {
    category: "Mobile",
    color: "primary",
    skills: [
      { name: "Flutter", icon: SiFlutter },
      { name: "Dart", icon: SiDart },
    ],
  },
  {
    category: "Otros",
    color: "accent",
    skills: [
      { name: "Ciberseguridad", icon: Shield },
      { name: "Arquitectura", icon: Code2 },
      { name: "Git", icon: SiGit },
      { name: "REST APIs", icon: Code2 },
      { name: "Despliegue", icon: Rocket },
    ],
  },
]

export default function Skills() {
  const [isVisible, setIsVisible] = useState(false)
  const sectionRef = useRef<HTMLElement>(null)

  useEffect(() => {
    const observer = new IntersectionObserver(
      ([entry]) => {
        if (entry.isIntersecting) {
          setIsVisible(true)
        }
      },
      { threshold: 0.1 },
    )

    if (sectionRef.current) {
      observer.observe(sectionRef.current)
    }

    return () => observer.disconnect()
  }, [])

  return (
    <section id="skills" ref={sectionRef} className="py-24 bg-background">
      <div className="container mx-auto px-4">
        <div
          className={`max-w-5xl mx-auto transition-all duration-1000 ${
            isVisible ? "opacity-100 translate-y-0" : "opacity-0 translate-y-10"
          }`}
        >
          <h2 className="text-4xl md:text-5xl font-bold mb-4 text-center">
            <span className="text-primary font-mono">{"<"}</span>
            Tech Stack
            <span className="text-accent font-mono">{" />"}</span>
          </h2>

          <div className="w-20 h-1 bg-gradient-to-r from-primary to-accent mx-auto mb-12" />

          <div className="grid md:grid-cols-2 gap-8">
            {skillCategories.map((category, idx) => (
              <div
                key={category.category}
                className="glass p-6 rounded-lg hover:border-primary/50 transition-all"
                style={{ animationDelay: `${idx * 100}ms` }}
              >
                <h3
                  className={`text-xl font-bold mb-6 ${category.color === "primary" ? "text-primary" : "text-accent"}`}
                >
                  {category.category}
                </h3>
                <div className="flex flex-wrap gap-4">
                  {category.skills.map((skill) => {
                    const Icon = skill.icon
                    return (
                      <div
                        key={skill.name}
                        className={`flex flex-col items-center gap-2 p-3 rounded-md border transition-all hover:scale-110 group ${
                          category.color === "primary"
                            ? "border-primary/30 bg-primary/5 hover:bg-primary/10"
                            : "border-accent/30 bg-accent/5 hover:bg-accent/10"
                        }`}
                      >
                        <Icon
                          className={`w-8 h-8 transition-colors ${
                            category.color === "primary"
                              ? "text-primary group-hover:text-primary"
                              : "text-accent group-hover:text-accent"
                          }`}
                        />
                        <span className="text-xs font-medium text-muted-foreground group-hover:text-foreground transition-colors">
                          {skill.name}
                        </span>
                      </div>
                    )
                  })}
                </div>
              </div>
            ))}
          </div>
        </div>
      </div>
    </section>
  )
}
