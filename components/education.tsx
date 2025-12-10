"use client"

import { useEffect, useRef, useState } from "react"
import { GraduationCap, Award, BookOpen, ExternalLink } from "lucide-react"

const education = [
  {
    institution: "Universidad de Investigación y Desarrollo (UDI)",
    degree: "Ingeniería de Sistemas",
    period: "2016 - 2021",
    location: "Barrancabermeja, Santander",
    type: "degree",
  },
  {
    institution: "SENA",
    degree: "Técnico en Redes de Datos",
    period: "2018",
    type: "certificate",
  },
  {
    institution: "SENA",
    degree: "Instalador de Fibra Óptica",
    period: "2018",
    type: "certificate",
  },
  {
    institution: "Instituto de Promoción Social",
    degree: "Técnico en Agroindustria Alimentaria",
    period: "2015",
    location: "Piedecuesta, Santander",
    type: "certificate",
  },
]

const platziCourses = [
  "Programación Básica",
  "Desarrollo Backend",
  "Flutter",
  "JavaScript Básico",
  "Algoritmos y Pensamiento Lógico",
  "Gestión de Dependencias con NPM",
  "Terminal y Línea de Comandos",
  "Fundamentos de Node.js",
  "Frontend Developer",
  "Responsive Design: Maquetación Mobile First",
  "Figma",
  "Figma Avanzado",
  "Despliegue de Aplicaciones",
  "JavaScript Engine (V8) y el Navegador",
  "Redes Informáticas de Internet",
  "Seguridad Informática para Empresas",
]

export default function Education() {
  const [isVisible, setIsVisible] = useState(false)
  const [showAllCourses, setShowAllCourses] = useState(false)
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

  const displayedCourses = showAllCourses ? platziCourses : platziCourses.slice(0, 8)

  return (
    <section id="education" ref={sectionRef} className="py-24 bg-gradient-to-b from-background to-card/30">
      <div className="container mx-auto px-4">
        <div
          className={`max-w-5xl mx-auto transition-all duration-1000 ${
            isVisible ? "opacity-100 translate-y-0" : "opacity-0 translate-y-10"
          }`}
        >
          <h2 className="text-4xl md:text-5xl font-bold mb-4 text-center">
            <span className="text-primary font-mono">{"<"}</span>
            Educación
            <span className="text-accent font-mono">{" />"}</span>
          </h2>

          <div className="w-20 h-1 bg-gradient-to-r from-primary to-accent mx-auto mb-12" />

          <div className="mb-12">
            <h3 className="text-2xl font-bold mb-6 flex items-center gap-2">
              <GraduationCap className="w-6 h-6 text-primary" />
              Educación Formal
            </h3>
            <div className="grid md:grid-cols-2 gap-6">
              {education.map((item, idx) => (
                <div
                  key={`${item.institution}-${idx}`}
                  className="glass p-6 rounded-lg hover:border-primary/50 transition-all group"
                  style={{ animationDelay: `${idx * 100}ms` }}
                >
                  <div className="flex items-start gap-4">
                    {item.type === "degree" ? (
                      <GraduationCap className="w-8 h-8 text-primary group-hover:scale-110 transition-transform flex-shrink-0" />
                    ) : (
                      <Award className="w-8 h-8 text-accent group-hover:scale-110 transition-transform flex-shrink-0" />
                    )}

                    <div className="flex-1">
                      <h4 className="font-bold text-lg mb-1">{item.institution}</h4>
                      <p className="text-primary font-semibold mb-2">{item.degree}</p>
                      <p className="text-sm text-muted-foreground font-mono">{item.period}</p>
                      {item.location && <p className="text-xs text-muted-foreground mt-1">{item.location}</p>}
                    </div>
                  </div>
                </div>
              ))}
            </div>
          </div>

          <div>
            <h3 className="text-2xl font-bold mb-6 flex items-center gap-2">
              <BookOpen className="w-6 h-6 text-accent" />
              Cursos y Certificaciones Platzi
            </h3>

            <div className="glass p-8 rounded-lg">
              <div className="grid sm:grid-cols-2 lg:grid-cols-3 gap-3 mb-6">
                {displayedCourses.map((course, idx) => (
                  <div
                    key={idx}
                    className="flex items-center gap-2 p-3 rounded-md bg-card/50 hover:bg-card transition-colors border border-transparent hover:border-primary/30"
                  >
                    <div className="w-2 h-2 rounded-full bg-primary flex-shrink-0" />
                    <p className="text-sm">{course}</p>
                  </div>
                ))}
              </div>

              <div className="flex justify-center gap-4">
                <button
                  onClick={() => setShowAllCourses(!showAllCourses)}
                  className="text-primary hover:text-accent transition-colors font-semibold text-sm flex items-center gap-2"
                >
                  {showAllCourses ? "Ver menos" : `Ver todos (${platziCourses.length})`}
                </button>
                <a
                  href="https://platzi.com/@sgiraldomor"
                  target="_blank"
                  rel="noopener noreferrer"
                  className="text-accent hover:text-primary transition-colors font-semibold text-sm flex items-center gap-2"
                >
                  Verificar certificaciones
                  <ExternalLink className="w-4 h-4" />
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  )
}
