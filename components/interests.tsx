"use client"

import { useEffect, useRef, useState } from "react"
import Image from "next/image"

const interests = [
  {
    name: "Cyberpunk 2077",
    image: "/cyberpunk-2077-v-character-neon-city.jpg",
    category: "Videojuegos",
  },
  {
    name: "Blade Runner",
    image: "/blade-runner-elegant-noir-scene-neon.jpg",
    category: "Sci-Fi",
  },
  {
    name: "The Witcher 3",
    image: "/the-witcher-3-geralt-elegant-scene.jpg",
    category: "Videojuegos",
  },
  {
    name: "Ghost in the Shell",
    image: "/ghost-in-the-shell-cyberpunk-anime-aesthetic.jpg",
    category: "Anime",
  },
  {
    name: "Star Wars",
    image: "/star-wars-elegant-cinematic-scene.jpg",
    category: "Sci-Fi",
  },
  {
    name: "Overwatch",
    image: "/overwatch-game-character-elegant-pose.jpg",
    category: "Videojuegos",
  },
]

export default function Interests() {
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
    <section id="interests" ref={sectionRef} className="py-24 bg-background">
      <div className="container mx-auto px-4">
        <div
          className={`max-w-6xl mx-auto transition-all duration-1000 ${
            isVisible ? "opacity-100 translate-y-0" : "opacity-0 translate-y-10"
          }`}
        >
          <h2 className="text-4xl md:text-5xl font-bold mb-4 text-center">
            <span className="text-primary font-mono">{"<"}</span>
            Intereses
            <span className="text-accent font-mono">{" />"}</span>
          </h2>

          <div className="w-20 h-1 bg-gradient-to-r from-primary to-accent mx-auto mb-12" />

          <div className="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
            {interests.map((interest, idx) => (
              <div
                key={interest.name}
                className="glass rounded-lg overflow-hidden hover:border-primary/50 transition-all hover:scale-105 group"
                style={{ animationDelay: `${idx * 50}ms` }}
              >
                <div className="relative h-48 overflow-hidden bg-card/50">
                  <Image
                    src={interest.image || "/placeholder.svg"}
                    alt={interest.name}
                    fill
                    className="object-cover transition-transform duration-300 group-hover:scale-110"
                  />
                  <div className="absolute inset-0 bg-gradient-to-t from-background/90 to-transparent" />
                </div>
                <div className="p-4">
                  <p className="font-bold text-lg mb-1">{interest.name}</p>
                  <p className="text-sm text-primary font-mono">{interest.category}</p>
                </div>
              </div>
            ))}
          </div>

          <p className="text-center text-muted-foreground mt-12 text-lg italic text-balance">
            &quot;En el cruce entre la tecnología y la cultura geek, encuentro mi inspiración.&quot;
          </p>
        </div>
      </div>
    </section>
  )
}
