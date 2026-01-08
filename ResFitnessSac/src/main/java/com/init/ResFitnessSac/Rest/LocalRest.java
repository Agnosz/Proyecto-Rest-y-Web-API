package com.init.ResFitnessSac.Rest;

import java.util.List;

import org.springframework.beans.factory.annotation.Autowired;
import org.springframework.http.ResponseEntity;
import org.springframework.web.bind.annotation.DeleteMapping;
import org.springframework.web.bind.annotation.GetMapping;
import org.springframework.web.bind.annotation.PathVariable;
import org.springframework.web.bind.annotation.PostMapping;
import org.springframework.web.bind.annotation.PutMapping;
import org.springframework.web.bind.annotation.RequestBody;
import org.springframework.web.bind.annotation.RequestMapping;
import org.springframework.web.bind.annotation.RestController;

import com.init.ResFitnessSac.entity.Local;
import com.init.ResFitnessSac.repository.LocalRepository;

@RestController
@RequestMapping("locales")
public class LocalRest {

	@Autowired
	LocalRepository localRepository;
	
	 @GetMapping
	    public ResponseEntity<List<Local>> getLocales(){
	        List<Local> listaLocales = localRepository.findAll();
	        return ResponseEntity.ok(listaLocales);
	    }

	    @RequestMapping(value="{idLocal}")
	    public ResponseEntity<Local> getLocalxId(@PathVariable("idLocal") int id){
	        Local local = localRepository.findById(id);
	        return ResponseEntity.ok(local);
	    }

	    @PostMapping()
	    public ResponseEntity<Local> crearLocal(@RequestBody Local local){
	        Local localGuardado = localRepository.save(local);
	        return ResponseEntity.ok(localGuardado);
	    }

	    @DeleteMapping(value="{idLocal}")
	    public ResponseEntity<Void> eliminarLocal(@PathVariable("idLocal") int id){
	        localRepository.deleteById(id);
	        return ResponseEntity.ok(null);
	    }

	    @PutMapping()
	    public ResponseEntity<Local> actualizarLocal(@RequestBody Local local){
	        Local localBD = localRepository.findById(local.getIdLocal()).orElse(null);
	        localBD.setNombre(local.getNombre());
	        localBD.setDireccion(local.getDireccion());
	        localBD.setCapacidad(local.getCapacidad());
	        localRepository.save(localBD);
	        return ResponseEntity.ok(localBD);
	    }
	
	
}
