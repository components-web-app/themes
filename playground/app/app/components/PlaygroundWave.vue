<!-- The gradient shows without JavaScript or WebGL. -->
<template>
  <div class="bg-linear-to-b from-default from-55% via-[#0a3640] via-82% to-default">
    <canvas
      ref="canvas"
      aria-hidden="true"
      class="block size-full"
    />
  </div>
</template>

<script setup lang="ts">
import { onBeforeUnmount, onMounted, useTemplateRef } from 'vue'

const FRAGMENT = `precision highp float; uniform vec2 r; uniform float t;
void main(){ vec2 u=gl_FragCoord.xy/r; float a=min(r.x/r.y,1.8); vec2 p=vec2((u.x-.5)*a,u.y);
float b=.27+.07*sin(p.x*2.1+t*.5)+.045*sin(p.x*3.7-t*.35+1.5)-.05*p.x;
vec3 c=vec3(0.); vec3 teal=vec3(0.,.80,.71), blue=vec3(.24,.30,.95), vio=vec3(.56,.34,.95), rose=vec3(1.,.52,.52);
for(int i=0;i<4;i++){ float f=float(i); float y=b-f*.07+.045*sin(p.x*(2.3+f*.45)+t*(.4+f*.07)+f*1.3);
float d=y-p.y; float edge=smoothstep(-.012,.018,d); float fall=exp(-max(d,0.)*(7.5-f*.7)); float halo=exp(-abs(d)*9.)*.16;
float m=clamp(u.x*1.15-.08+.16*sin(f*1.7+t*.2+p.x),0.,1.);
vec3 k=mix(teal,blue,smoothstep(.0,.48,m)); k=mix(k,vio,smoothstep(.42,.74,m)); k=mix(k,rose,smoothstep(.74,1.,m));
c=mix(c,k*(fall*.95+.03),edge*.9)+k*halo*(1.-edge); }
vec3 bg=vec3(.047,.047,.059); c=bg+c*smoothstep(0.,.26,u.y);
c+=(fract(sin(dot(gl_FragCoord.xy,vec2(12.9898,78.233)))*43758.5453)-.5)/160.;
gl_FragColor=vec4(c,1.); }`
const VERTEX = 'attribute vec2 p;void main(){gl_Position=vec4(p,0.,1.);}'

const canvas = useTemplateRef<HTMLCanvasElement>('canvas')
let stop = () => {}

onMounted(() => {
  const element = canvas.value
  const gl = element?.getContext('webgl', { antialias: false })
  if (!element || !gl) {
    return
  }
  const program = gl.createProgram()
  for (const [type, source] of [[gl.VERTEX_SHADER, VERTEX], [gl.FRAGMENT_SHADER, FRAGMENT]] as const) {
    const shader = gl.createShader(type)!
    gl.shaderSource(shader, source)
    gl.compileShader(shader)
    gl.attachShader(program, shader)
  }
  gl.bindAttribLocation(program, 0, 'p')
  gl.linkProgram(program)
  if (!gl.getProgramParameter(program, gl.LINK_STATUS)) {
    return
  }
  gl.useProgram(program)
  gl.bindBuffer(gl.ARRAY_BUFFER, gl.createBuffer())
  gl.bufferData(gl.ARRAY_BUFFER, new Float32Array([-1, -1, 3, -1, -1, 3]), gl.STATIC_DRAW)
  gl.enableVertexAttribArray(0)
  gl.vertexAttribPointer(gl.getAttribLocation(program, 'p'), 2, gl.FLOAT, false, 0, 0)
  const resolution = gl.getUniformLocation(program, 'r')
  const time = gl.getUniformLocation(program, 't')
  const still = matchMedia('(prefers-reduced-motion: reduce)').matches
  let frame = 0
  // The page's clock, so the wave carries on from one page to the next.
  let last = still ? 0 : performance.now()
  const draw = (ms: number) => {
    last = ms
    gl.uniform1f(time, 2 + ms / 2600)
    gl.drawArrays(gl.TRIANGLES, 0, 3)
  }
  const loop = (ms: number) => {
    // About 30 frames a second.
    if (ms - last > 32) {
      draw(ms)
    }
    frame = requestAnimationFrame(loop)
  }
  const resize = new ResizeObserver(() => {
    element.width = Math.min(1600, element.clientWidth)
    element.height = element.clientHeight
    gl.viewport(0, 0, element.width, element.height)
    gl.uniform2f(resolution, element.width, element.height)
    draw(last)
  })
  resize.observe(element)
  const visible = new IntersectionObserver((entries) => {
    cancelAnimationFrame(frame)
    if (entries.at(-1)?.isIntersecting && !still) {
      frame = requestAnimationFrame(loop)
    }
  })
  visible.observe(element)
  stop = () => {
    cancelAnimationFrame(frame)
    resize.disconnect()
    visible.disconnect()
    gl.getExtension('WEBGL_lose_context')?.loseContext()
  }
})
onBeforeUnmount(() => stop())
</script>
